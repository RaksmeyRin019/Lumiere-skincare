<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderApproval extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected static string $view =
        'filament.resources.order-resource.pages.order-approval';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label('Approve Order')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->action(function (): void {
                    DB::transaction(function () {
                        $order = Order::query()
                            ->lockForUpdate()
                            ->findOrFail($this->getRecord()->getKey());

                        if ($order->status !== 'pending') {
                            throw ValidationException::withMessages([
                                'status' => 'This order is not pending.',
                            ]);
                        }

                        $order->update([
                            'status' => 'processing',
                        ]);
                    });

                    Notification::make()
                        ->title('Order approved successfully')
                        ->success()
                        ->send();

                    $this->refreshFormData(['status']);
                }),

            Action::make('reject')
                ->label('Reject Order')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->form([
                    Textarea::make('reason')
                        ->label('Rejection Reason')
                        ->required()
                        ->maxLength(2000),
                ])
                ->action(function (array $data): void {
                    DB::transaction(function () {
                        $order = Order::query()
                            ->lockForUpdate()
                            ->findOrFail($this->getRecord()->getKey());

                        if ($order->status !== 'pending') {
                            throw ValidationException::withMessages([
                                'status' => 'This order is not pending.',
                            ]);
                        }

                        $order->update([
                            'status' => 'cancelled',
                        ]);
                    });

                    Notification::make()
                        ->title('Order rejected')
                        ->body('Reason: ' . $data['reason'])
                        ->success()
                        ->send();

                    $this->refreshFormData(['status']);
                }),

            Action::make('back')
                ->label('Back to Carts')
                ->icon('heroicon-o-arrow-left')
                ->url(OrderResource::getUrl('index')),

        ];
    }
}
