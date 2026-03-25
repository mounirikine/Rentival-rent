<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterAgencyRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(RegisterAgencyRequest $request)
    {
        $user = DB::transaction(function () use ($request) {
            $agency = Agency::query()->create([
                'uuid' => (string) Str::uuid(),
                'name' => $request->string('agency_name')->toString(),
                'slug' => Str::slug($request->string('agency_name')->toString()).'-'.Str::lower(Str::random(5)),
                'owner_name' => $request->string('owner_name')->toString(),
                'email' => $request->string('email')->toString(),
                'phone' => $request->input('phone'),
                'country' => $request->input('country'),
                'city' => $request->input('city'),
                'address' => $request->input('address'),
                'status' => 'pending',
            ]);

            $user = User::query()->create([
                'agency_id' => $agency->id,
                'name' => $request->string('owner_name')->toString(),
                'email' => $request->string('email')->toString(),
                'phone' => $request->input('phone'),
                'country' => $request->input('country'),
                'city' => $request->input('city'),
                'address' => $request->input('address'),
                'job_title' => 'Owner',
                'password' => $request->string('password')->toString(),
            ]);

            if (method_exists($user, 'assignRole') && \Spatie\Permission\Models\Role::query()->where('name', 'Owner')->exists()) {
                $user->assignRole('Owner');
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Agency account created successfully. Select a subscription plan to continue.',
            'data' => $this->authPayload($this->hydrateAuthUser($user)),
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], (bool) ($credentials['remember'] ?? false))) {
            return response()->json(['message' => 'The provided credentials are incorrect.'], 422);
        }

        $request->session()->regenerate();

        $user = $request->user();

        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        return response()->json([
            'message' => 'Login successful.',
            'data' => $this->authPayload($this->hydrateAuthUser($user)),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function me(Request $request)
    {
        return response()->json([
            'data' => $this->authPayload($this->hydrateAuthUser($request->user())),
        ]);
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $status = Password::sendResetLink($request->validated());

        return response()->json([
            'message' => __($status),
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return response()->json([
            'message' => __($status),
        ], $status === Password::PASSWORD_RESET ? 200 : 422);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();
        $userData = Arr::only($data, ['name', 'email', 'phone', 'country', 'city', 'address', 'job_title', 'password']);

        if ($request->hasFile('avatar_path')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $userData['avatar_path'] = $request->file('avatar_path')->store('users/avatars', 'public');
        } else {
            unset($userData['avatar_path']);
        }

        if (empty($userData['password'])) {
            unset($userData['password']);
        }

        $user->update($userData);

        if ($this->canManageAgencyProfile($user) && $user->agency) {
            $agencyData = [
                'name' => $data['agency_name'] ?? $user->agency->name,
                'email' => $data['agency_email'] ?? $user->agency->email,
                'phone' => $data['agency_phone'] ?? $user->agency->phone,
                'country' => $data['agency_country'] ?? $user->agency->country,
                'city' => $data['agency_city'] ?? $user->agency->city,
                'address' => $data['agency_address'] ?? $user->agency->address,
                'language' => $data['agency_language'] ?? $user->agency->language,
                'currency' => $data['agency_currency'] ?? $user->agency->currency,
                'timezone' => $data['agency_timezone'] ?? $user->agency->timezone,
            ];

            if ($request->hasFile('agency_logo_path')) {
                if ($user->agency->logo_path) {
                    Storage::disk('public')->delete($user->agency->logo_path);
                }

                $agencyData['logo_path'] = $request->file('agency_logo_path')->store('agencies/logos', 'public');
            }

            $user->agency->update($agencyData);
        }

        return response()->json([
            'message' => 'Profile updated successfully.',
            'data' => $this->authPayload($this->hydrateAuthUser($user)),
        ]);
    }

    protected function hydrateAuthUser(User $user): User
    {
        $user = $user->fresh(['agency.currentSubscription.plan', 'roles', 'permissions', 'branch']) ?? $user;

        if ($user->agency) {
            $user->agency->loadCount(['branches', 'users', 'vehicles']);
        }

        return $user;
    }

    protected function canManageAgencyProfile(User $user): bool
    {
        if ($user->is_super_admin) {
            return true;
        }

        return $user->hasAnyRole(['Owner', 'Manager'])
            || $user->can('manage settings')
            || $user->can('manage subscriptions');
    }

    protected function authPayload(User $user): array
    {
        return [
            'user' => $user,
            'roles' => $user->getRoleNames()->values()->all(),
            'permissions' => $user->getAllPermissions()->pluck('name')->values()->all(),
            'agency' => $user->agency,
            'branch' => $user->branch,
            'subscription' => $user->agency?->currentSubscription,
        ];
    }
}
