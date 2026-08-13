<?php

namespace App\Http\Controllers\Api\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment\Package;
use App\Models\Payment\Payment;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    use ApiResponse;
    public function checkout(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:packages,id'
        ]);

        $package = Package::where('is_active', true)->findOrFail($request->package_id);
        $user = $request->user();

        $payment = Payment::create([
            'user_id'    => $user->id,
            'package_id' => $package->id,
            'amount'     => $package->price,
            'gateway'    => 'paymob',
            'status'     => 'pending',
        ]);

        try {
            $authResponse = Http::post('https://accept.paymob.com/api/auth/tokens', [
                'api_key' => env('PAYMOB_API_KEY')
            ]);
            $authToken = $authResponse->json()['token'];

            $amountInCents = $package->price * 100;

            $orderResponse = Http::post('https://accept.paymob.com/api/ecommerce/orders', [
                'auth_token'      => $authToken,
                'delivery_needed' => 'false',
                'amount_cents'    => $amountInCents,
                'currency'        => 'EGP',
                'merchant_order_id' => $payment->id,
            ]);
            $paymobOrderId = $orderResponse->json()['id'];

            $payment->update(['order_id' => $paymobOrderId]);

            $paymentKeyResponse = Http::post('https://accept.paymob.com/api/acceptance/payment_keys', [
                'auth_token'     => $authToken,
                'amount_cents'   => $amountInCents,
                'expiration'     => 3600,
                'order_id'       => $paymobOrderId,
                'billing_data'   => [
                    'apartment'    => 'NA',
                    'email'        => $user->email ?? 'test@test.com',
                    'floor'        => 'NA',
                    'first_name'   => $user->name,
                    'street'       => 'NA',
                    'building'     => 'NA',
                    'phone_number' => $user->phone,
                    'shipping_method' => 'NA',
                    'postal_code'  => 'NA',
                    'city'         => 'NA',
                    'country'      => 'EG',
                    'last_name'    => $user->name,
                    'state'        => 'NA',
                ],
                'currency'       => 'EGP',
                'integration_id' => env('PAYMOB_INTEGRATION_ID'),
            ]);

            $paymentToken = $paymentKeyResponse->json()['token'];

            $iframeLink = "https://accept.paymob.com/api/acceptance/iframes/" . env('PAYMOB_IFRAME_ID') . "?payment_token=" . $paymentToken;



            return $this->successResponse([
                'payment_link' => $iframeLink,
                'payment_id'   => $payment->id
            ], 'Payment link generated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to communicate with payment gateway: ' . $e->getMessage(), null, 500);
        }
    }
    public function callback(Request $request)
    {
        $success = $request->success;

        if ($success === "true") {
            return view('payment.success');
        } else {
            return view('payment.failed');
        }
    }

    public function webhook(Request $request)
    {
        $data = $request->obj;

        $paymobOrderId = $data['order']['id'];
        $success = $data['success'];
        $payment = Payment::where('order_id', $paymobOrderId)->first();

        if ($payment && $payment->status === 'pending') {
            if ($success === true) {
                $payment->update(['status' => 'paid']);

                $payment->user->increment('coins', $payment->amount);
            } else {
                $payment->update(['status' => 'failed']);
            }
        }
        return response()->json(['message' => 'Webhook received successfully'], 200);
    }
}
