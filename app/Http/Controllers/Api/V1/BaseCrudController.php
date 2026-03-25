<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EntityResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

abstract class BaseCrudController extends Controller
{
    protected string $model;

    protected array $with = [];

    protected array $search = [];

    protected array $filters = [];

    protected array $fileFields = [];

    protected array $multipleFileFields = [];

    public function index(Request $request)
    {
        $query = $this->query()->with($this->with);

        if ($search = $request->string('search')->trim()->toString()) {
            if (empty($this->search)) {
                return EntityResource::collection($query->latest()->paginate((int) $request->integer('per_page', 15)));
            }

            $query->where(function (Builder $builder) use ($search) {
                foreach ($this->search as $index => $field) {
                    $method = $index === 0 ? 'where' : 'orWhere';
                    $builder->{$method}($field, 'like', "%{$search}%");
                }
            });
        }

        foreach ($this->filters as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->input($field));
            }
        }

        $records = $query->latest()->paginate((int) $request->integer('per_page', 15));

        return EntityResource::collection($records);
    }

    public function show(string $id)
    {
        return EntityResource::make($this->findModel($id)->load($this->with));
    }

    protected function storeValidated(FormRequest $request)
    {
        $record = $this->query()->create($this->payload($request));

        $this->afterSave($record, $request);

        return EntityResource::make($record->fresh()->load($this->with));
    }

    protected function updateValidated(FormRequest $request, string $id)
    {
        $record = $this->findModel($id);
        $record->update($this->payload($request, $record));

        $this->afterSave($record, $request);

        return EntityResource::make($record->fresh()->load($this->with));
    }

    public function destroy(string $id)
    {
        $this->findModel($id)->delete();

        return response()->json(['message' => 'Record deleted successfully.']);
    }

    protected function payload(FormRequest $request, ?Model $record = null): array
    {
        $data = $request->validated();

        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $decoded = json_decode($value, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $data[$key] = $decoded;
                }
            }
        }

        foreach ($this->fileFields as $field => $directory) {
            if ($request->hasFile($field)) {
                if ($record?->{$field}) {
                    Storage::disk('public')->delete($record->{$field});
                }

                $data[$field] = $request->file($field)->store($directory, 'public');
            } else {
                unset($data[$field]);
            }
        }

        foreach ($this->multipleFileFields as $field => $directory) {
            if ($request->hasFile($field)) {
                $data[$field] = collect($request->file($field))
                    ->map(fn ($file) => $file->store($directory, 'public'))
                    ->all();
            } else {
                unset($data[$field]);
            }
        }

        return $data;
    }

    protected function afterSave(Model $record, FormRequest $request): void
    {
    }

    protected function findModel(string $id): Model
    {
        return $this->query()->with($this->with)->findOrFail($id);
    }

    protected function query(): Builder
    {
        return $this->model::query();
    }
}
