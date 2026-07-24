<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;

class PaymentCallbackController extends Controller
{
    public function __invoke(Request $request, PaymentGatewayService $service)
    {
        $authority = $request->input('Authority') ?? $request->input('authority');

        if (! $authority) {
            return redirect()->route('home')->with('error', 'اطلاعات پرداخت نامعتبر است.');
        }

        $transaction = $service->verify($authority);

        return $transaction->status === TransactionStatus::Success
            ? redirect()->route('home')->with('success', 'پرداخت با موفقیت انجام شد.')
            : redirect()->route('home')->with('error', 'پرداخت ناموفق بود.');
    }
}
