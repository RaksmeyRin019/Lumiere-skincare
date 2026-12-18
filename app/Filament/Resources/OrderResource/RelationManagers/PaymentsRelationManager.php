<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use App\Models\Order;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Payment Management';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('payment_reference')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('payment_reference')
            ->columns([
                TextColumn::make('payment_reference')
                    ->label('Payment Reference')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('provider')
                    ->placeholder('-'),

                TextColumn::make('method')
                    ->label('Payment Method')
                    ->searchable(),

                TextColumn::make('amount')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),

                TextColumn::make('currency'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        'refunded' => 'gray',
                        default => 'secondary',
                    }),

                TextColumn::make('transaction_id')
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('paid_at')
                    ->dateTime()
                    ->placeholder('-'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('gateway_response.admin_refund.amount')
                    ->label('Refund Amount')
                    ->money('USD')
                    ->placeholder('-'),

                TextColumn::make('gateway_response.admin_refund.reason')
                    ->label('Refund Reason')
                    ->limit(40)
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('gateway_response.admin_refund.recorded_at')
                    ->label('Refund Date')
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('receipt_path')
                    ->label('Receipt')
                    ->formatStateUsing(fn ($state) => filled($state) ? 'Uploaded' : 'Not uploaded')
                    ->badge()
                    ->color(fn ($state) => filled($state) ? 'success' : 'gray'),

                TextColumn::make('receipt_submitted_at')
                    ->label('Receipt Submitted')
                    ->dateTime()
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('rejection_reason')
                    ->label('Rejection Reason')
                    ->limit(50)
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('verifier.name')
                    ->label('Reviewed By')
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('verified_at')
                    ->label('Reviewed At')
                    ->dateTime()
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Payment Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
            ])
            ->headerActions([
                // CreateAction::make(),
                Action::make('recordPayment')
                    ->label('Record Payment')
                    ->icon('heroicon-o-plus-circle')
                    ->color('primary')
                    ->form([
                        TextInput::make('payment_reference')
                            ->label('Payment Reference')
                            ->nullable()
                            ->maxLength(255),

                        TextInput::make('provider')
                            ->label('Payment Provider')
                            ->placeholder('ABA, Wing, PayPal, etc.')
                            ->maxLength(255),

                        TextInput::make('method')
                            ->label('Payment Method')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('ABA, cash, bank transfer, etc.'),

                        TextInput::make('amount')
                            ->numeric()
                            ->required()
                            ->minValue(0.01)
                            ->default(fn () => $this->remainingAmount(
                                $this->getOwnerRecord()
                            )),

                        TextInput::make('currency')
                            ->default(fn () => $this->getOwnerRecord()->currency)
                            ->required()
                            ->maxLength(3),

                        TextInput::make('transaction_id')
                            ->label('Transaction ID')
                            ->maxLength(255),
                    ])
                    ->action(function (array $data): void {
                        $orderId = $this->getOwnerRecord()->getKey();

                        DB::transaction(function () use ($data, $orderId) {
                            $order = Order::whereKey($orderId)
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($order->status === 'cancelled') {
                                throw ValidationException::withMessages([
                                    'payment' => 'Cannot record a payment for a cancelled order.',
                                ]);
                            }

                            $amount = round((float) $data['amount'], 2);
                            $remaining = $this->remainingAmount($order);

                            if ($amount <= 0 || $amount > $remaining) {
                                throw ValidationException::withMessages([
                                    'amount' => "Payment amount cannot exceed the remaining amount: {$remaining} {$order->currency}.",
                                ]);
                            }

                            if (strtoupper($data['currency']) !== strtoupper($order->currency)) {
                                throw ValidationException::withMessages([
                                    'currency' => 'Payment currency must match the order currency.',
                                ]);
                            }

                            $order->payments()->create([
                                'payment_reference' => filled($data['payment_reference'] ?? null)
                                    ? $data['payment_reference']
                                    : null,
                                'provider' => $data['provider'] ?? null,
                                'method' => $data['method'],
                                'amount' => $amount,
                                'currency' => strtoupper($data['currency']),
                                'status' => 'pending',
                                'transaction_id' => $data['transaction_id'] ?? null,
                            ]);

                            $this->syncOrderPaymentStatus($order);
                        });

                        \Filament\Notifications\Notification::make()
                            ->title('Payment recorded successfully')
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                EditAction::make(),
                Action::make('viewReceipt')
                    ->label('View Receipt')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading('Customer Payment Receipt')
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->visible(fn (Payment $record) =>
                        $record->method === 'bank_transfer'
                        && filled($record->receipt_path)
                        && Storage::disk('local')->exists($record->receipt_path)
                    )
                    ->modalContent(function (Payment $record) {
                        $disk = Storage::disk('local');
                        $path = $record->receipt_path;

                        if (! $disk->exists($path)) {
                            return new HtmlString(
                                '<p class="text-danger-600">Receipt file not found.</p>'
                            );
                        }

                        $mimeType = $disk->mimeType($path);

                        if (! in_array($mimeType, [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ], true)) {
                            return new HtmlString(
                                '<p class="text-danger-600">Unsupported receipt image.</p>'
                            );
                        }

                        $image = base64_encode($disk->get($path));

                        return new HtmlString(
                            '<div class="flex justify-center">
                                <img
                                    src="data:' . e($mimeType) . ';base64,' . $image . '"
                                    alt="Customer payment receipt"
                                    class="max-h-[70vh] max-w-full rounded-lg object-contain"
                                >
                            </div>'
                        );
                    }),
                DeleteAction::make(),
                Action::make('markAsPaid')
                    ->label('Approve Payment')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Customer Payment')
                    ->modalDescription(
                        'Confirm only after checking the actual bank transaction and verifying the amount.'
                    )
                    ->visible(fn (Payment $record) =>
                        $record->status === 'pending'
                        && (
                            $record->method !== 'bank_transfer'
                            || filled($record->receipt_path)
                        )
                    )
                    ->action(function (Payment $record): void {
                        DB::transaction(function () use ($record) {
                            $order = Order::whereKey($record->order_id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            $payment = Payment::whereKey($record->id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($payment->status !== 'pending') {
                                throw ValidationException::withMessages([
                                    'payment' => 'Only pending payments can be approved.',
                                ]);
                            }

                            if (
                                $payment->method === 'bank_transfer'
                                && ! filled($payment->receipt_path)
                            ) {
                                throw ValidationException::withMessages([
                                    'payment' => 'The customer must upload a receipt first.',
                                ]);
                            }

                            $payment->update([
                                'status' => 'paid',
                                'paid_at' => now(),
                                'verified_by' => auth()->id(),
                                'verified_at' => now(),
                                'rejection_reason' => null,
                            ]);

                            $this->syncOrderPaymentStatus($order);
                        });

                        \Filament\Notifications\Notification::make()
                            ->title('Payment approved successfully')
                            ->success()
                            ->send();
                    }),

                Action::make('markAsFailed')
                    ->label('Mark as Failed')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Textarea::make('reason')
                            ->label('Failure Reason')
                            ->rows(3),
                    ])
                    ->visible(fn (Payment $record) => $record->status === 'pending')
                    ->action(function (Payment $record, array $data): void {
                        DB::transaction(function () use ($record, $data) {
                            $order = Order::whereKey($record->order_id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            $payment = Payment::whereKey($record->id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($payment->status !== 'pending') {
                                throw ValidationException::withMessages([
                                    'payment' => 'Only pending payments can be marked as failed.',
                                ]);
                            }

                            $response = $payment->gateway_response ?? [];
                            $response['admin_failure'] = [
                                'reason' => $data['reason'] ?? null,
                                'recorded_at' => now()->toDateTimeString(),
                            ];

                            $payment->update([
                                'status' => 'failed',
                                'gateway_response' => $response,
                            ]);

                            $this->syncOrderPaymentStatus($order);
                        });
                    }),

                Action::make('refund')
                    ->label('Refund')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Confirm Full Refund')
                    ->modalDescription(
                        'Process the refund through your payment provider first. Confirm here only after the refund has actually been completed.'
                    )
                    ->form([
                        Textarea::make('reason')
                            ->label('Refund Reason')
                            ->required()
                            ->rows(3),
                    ])
                    ->visible(fn (Payment $record) => $record->status === 'paid')
                    ->action(function (Payment $record, array $data): void {
                        DB::transaction(function () use ($record, $data) {
                            $order = Order::whereKey($record->order_id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            $payment = Payment::whereKey($record->id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($payment->status !== 'paid') {
                                throw ValidationException::withMessages([
                                    'payment' => 'Only paid payments can be refunded.',
                                ]);
                            }

                            $response = $payment->gateway_response ?? [];
                            $response['admin_refund'] = [
                                'reason' => $data['reason'],
                                'amount' => $payment->amount,
                                'currency' => $payment->currency,
                                'recorded_at' => now()->toDateTimeString(),
                            ];

                            $payment->update([
                                'status' => 'refunded',
                                'gateway_response' => $response,
                            ]);

                            $this->syncOrderPaymentStatus($order);
                        });
                    }),

                Action::make('rejectReceipt')
                    ->label('Reject Receipt')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Textarea::make('reason')
                            ->label('Reason for rejection')
                            ->required()
                            ->maxLength(1000)
                            ->rows(3),
                    ])
                    ->visible(fn (Payment $record) =>
                        $record->method === 'bank_transfer'
                        && $record->status === 'pending'
                        && filled($record->receipt_path)
                    )
                    ->action(function (Payment $record, array $data): void {
                        DB::transaction(function () use ($record, $data) {
                            $payment = Payment::whereKey($record->id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($payment->status !== 'pending') {
                                throw ValidationException::withMessages([
                                    'payment' => 'Only pending payments can be rejected.',
                                ]);
                            }

                            $payment->update([
                                'rejection_reason' => $data['reason'],
                                'verified_by' => auth()->id(),
                                'verified_at' => now(),
                            ]);
                        });

                        \Filament\Notifications\Notification::make()
                            ->title('Receipt rejected')
                            ->body('The customer can upload a replacement receipt.')
                            ->warning()
                            ->send();
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])->defaultSort('created_at', 'desc');
    }

    private function remainingAmount(Order $order): float
    {
        $reservedAmount = (float) $order->payments()
            ->whereIn('status', ['pending', 'paid'])
            ->sum('amount');

        return round(max(0, (float) $order->total - $reservedAmount), 2);
    }

    private function syncOrderPaymentStatus(Order $order): void
    {
        $payments = $order->payments()->get();

        $paidAmount = (float) $payments
            ->where('status', 'paid')
            ->sum('amount');

        $refundedAmount = (float) $payments
            ->where('status', 'refunded')
            ->sum('amount');

        $hasPending = $payments->contains(
            fn (Payment $payment) => $payment->status === 'pending'
        );

        $hasFailed = $payments->contains(
            fn (Payment $payment) => $payment->status === 'failed'
        );

        $orderTotal = (float) $order->total;

        if ($orderTotal > 0 && $refundedAmount >= $orderTotal && $paidAmount == 0) {
            $status = 'refunded';
        } elseif ($orderTotal > 0 && $paidAmount >= $orderTotal) {
            $status = 'paid';
        } elseif ($hasPending || $paidAmount > 0 || $refundedAmount > 0) {
            $status = 'pending';
        } elseif ($hasFailed) {
            $status = 'failed';
        } else {
            $status = 'unpaid';
        }

        $order->update([
            'payment_status' => $status,
        ]);
    }
}
