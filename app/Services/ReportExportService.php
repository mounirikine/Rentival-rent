<?php

namespace App\Services;

use App\Exports\ArrayExport;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportExportService
{
    public function export(string $type, string $format = 'csv'): BinaryFileResponse
    {
        [$rows, $headings] = match ($type) {
            'payments' => $this->paymentsRows(),
            'expenses' => $this->expensesRows(),
            'vehicles' => $this->vehiclesRows(),
            default => $this->reservationsRows(),
        };

        $extension = $format === 'xlsx' ? 'xlsx' : 'csv';

        return Excel::download(new ArrayExport($rows, $headings), "rentiva-{$type}.{$extension}");
    }

    protected function paymentsRows(): array
    {
        $rows = Payment::query()
            ->latest('payment_date')
            ->get(['id', 'client_id', 'amount', 'payment_method', 'payment_date', 'status'])
            ->map(fn (Payment $payment) => [
                $payment->id,
                $payment->client_id,
                $payment->amount,
                $payment->payment_method,
                optional($payment->payment_date)->toDateString(),
                $payment->status,
            ]);

        return [$rows, ['ID', 'Client', 'Amount', 'Method', 'Date', 'Status']];
    }

    protected function expensesRows(): array
    {
        $rows = Expense::query()
            ->latest('expense_date')
            ->get(['id', 'category', 'title', 'amount', 'expense_date'])
            ->map(fn (Expense $expense) => [
                $expense->id,
                $expense->category,
                $expense->title,
                $expense->amount,
                optional($expense->expense_date)->toDateString(),
            ]);

        return [$rows, ['ID', 'Category', 'Title', 'Amount', 'Date']];
    }

    protected function vehiclesRows(): array
    {
        $rows = Vehicle::query()
            ->latest()
            ->get(['id', 'brand', 'model', 'plate_number', 'status', 'daily_price'])
            ->map(fn (Vehicle $vehicle) => [
                $vehicle->id,
                $vehicle->brand,
                $vehicle->model,
                $vehicle->plate_number,
                $vehicle->status,
                $vehicle->daily_price,
            ]);

        return [$rows, ['ID', 'Brand', 'Model', 'Plate', 'Status', 'Daily Price']];
    }

    protected function reservationsRows(): array
    {
        $rows = Reservation::query()
            ->latest('pickup_date')
            ->get(['id', 'client_id', 'vehicle_id', 'pickup_date', 'return_date', 'status'])
            ->map(fn (Reservation $reservation) => [
                $reservation->id,
                $reservation->client_id,
                $reservation->vehicle_id,
                optional($reservation->pickup_date)->toDateString(),
                optional($reservation->return_date)->toDateString(),
                $reservation->status,
            ]);

        return [$rows, ['ID', 'Client', 'Vehicle', 'Pickup', 'Return', 'Status']];
    }
}
