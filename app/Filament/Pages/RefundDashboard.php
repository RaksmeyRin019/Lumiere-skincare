<?php

namespace App\Filament\Pages;

use App\Models\Payment;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Livewire\WithPagination;

class RefundDashboard extends Page
{
    use WithPagination;
    
    // protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationIcon = 'heroicon-o-arrow-uturn-left';

    protected static ?string $navigationLabel = 'Refund Dashboard';

    protected static ?string $title = 'Refund Dashboard';

    protected static ?string $navigationGroup = 'Sales Management';

    protected static ?int $navigationSort = 5;

    protected static string $view = 'filament.pages.refund-dashboard';

    // protected static bool $shouldRegisterNavigation = false;

    public string $search = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    /**
     * Refund transaction query.
     */
    public function getRefundQuery(): Builder
    {
        return Payment::query()
            ->with('order')
            ->where('status', 'refunded')
            ->when($this->search, function (Builder $query) {
                $search = $this->search;

                $query->where(function (Builder $q) use ($search) {
                    $q->where('payment_reference', 'like', "%{$search}%")
                        ->orWhere('transaction_id', 'like', "%{$search}%")
                        ->orWhere('method', 'like', "%{$search}%")
                        ->orWhereHas('order', function (Builder $orderQuery) use ($search) {
                            $orderQuery->where('order_number', 'like', "%{$search}%")
                                ->orWhere('customer_name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($this->dateFrom, fn (Builder $query) =>
                $query->whereDate('updated_at', '>=', $this->dateFrom)
            )
            ->when($this->dateTo, fn (Builder $query) =>
                $query->whereDate('updated_at', '<=', $this->dateTo)
            )
            ->latest('updated_at');
    }

    /**
     * Total refunded amount.
     */
    public function getTotalRefundedProperty(): float
    {
        return (float) Payment::where('status', 'refunded')->sum('amount');
    }

    /**
     * Total refund transactions.
     */
    public function getRefundCountProperty(): int
    {
        return Payment::where('status', 'refunded')->count();
    }

    /**
     * Number of unique refunded orders.
     */
    public function getRefundedOrdersProperty(): int
    {
        return Payment::where('status', 'refunded')
            ->distinct('order_id')
            ->count('order_id');
    }

    /**
     * Refund amount this month.
     */
    public function getMonthlyRefundedProperty(): float
    {
        return (float) Payment::where('status', 'refunded')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('amount');
    }

    /**
     * Refund transaction history.
     */
    public function getRefundsProperty()
    {
        return $this->getRefundQuery()->paginate(10);
    }

    /**
     * Monthly refund chart data.
     */
    public function getMonthlyChartDataProperty(): array
    {
        $months = collect(range(1, 12))->mapWithKeys(
            fn ($month) => [$month => 0]
        );

        $results = Payment::query()
            ->where('status', 'refunded')
            ->whereYear('updated_at', now()->year)
            ->selectRaw('MONTH(updated_at) as month, SUM(amount) as total')
            ->groupByRaw('MONTH(updated_at)')
            ->pluck('total', 'month');

        foreach ($results as $month => $total) {
            $months[$month] = (float) $total;
        }

        return [
            'labels' => $months->keys()->map(
                fn ($month) => now()->month($month)->format('M')
            )->values()->all(),
            'data' => $months->values()->all(),
        ];
    }
}
