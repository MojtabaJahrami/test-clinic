<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\TransactionStatus;
use App\Models\Appointment;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;

class PaymentGatewayService
{
    public function pay(Appointment $appointment): \Illuminate\Http\RedirectResponse
    {
        $amount = $appointment->payableAmount();

        $transaction = Transaction::create([
            'appointment_id' => $appointment->id,
            'amount'         => $amount,
            'gateway'        => config('payment.default', 'zarinpal'),
            'status'         => TransactionStatus::Pending->value,
        ]);

        $invoice = (new Invoice)->amount(max(1000, intdiv($amount, 10)));

        return Payment::purchase($invoice, function ($driver, $transactionId) use ($transaction) {
            $transaction->update([
                'gateway_reference' => $transactionId,
                'meta'              => ['authority' => $transactionId],
            ]);
        })->pay()->render();
    }

    public function verify(string $authority): Transaction
    {
        $transaction = Transaction::where('gateway_reference', $authority)->firstOrFail();

        return DB::transaction(function () use ($transaction, $authority) {
            try {
                $receipt = Payment::amount(max(1000, intdiv($transaction->amount, 10)))
                    ->transactionId($authority)
                    ->verify();

                $transaction->update([
                    'status'  => TransactionStatus::Success->value,
                    'paid_at' => now(),
                    'meta'    => array_merge($transaction->meta ?? [], [
                        'ref_id' => $receipt->getReferenceId(),
                    ]),
                ]);

                $payment = $transaction->appointment->payments()->create([
                    'amount'  => $transaction->amount,
                    'method'  => PaymentMethod::Online->value,
                    'status'  => PaymentStatus::Paid->value,
                    'paid_at' => now(),
                ]);
                $transaction->update(['payment_id' => $payment->id]);

                $transaction->appointment->update(['status' => AppointmentStatus::Confirmed->value]);
            } catch (\Throwable $e) {
                $transaction->update([
                    'status' => TransactionStatus::Failed->value,
                    'meta'   => array_merge($transaction->meta ?? [], ['error' => $e->getMessage()]),
                ]);
            }

            return $transaction->fresh();
        });
    }
}
