<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User\UserPricing;
use Auth;
use Bavix\Wallet\Models\Transaction;
use Illuminate\Http\Request;

class PayRegistrationFeeController extends Controller
{
    public function index()
    {
        return view('auth.pay-registration-fee');
    }

    public function store()
    {
        $user = Auth::user();
        $amount = UserPricing::all()->where('by_role', '=', 'Default')
            ->first()
            ->pricing[auth()->user()->getRoleNames()->first()];
        $api_url = 'https://goldenox.in/api/create-order';
        $o = rand(000000, 9999999);
        $tran = $user->deposit(0, [
            'type' => 'user-registration',
            'service' => 'User Registration',
            'order_id' => $o,
            'meta' => [
                'amount' => $amount,
                'method' => 'UPI',
                'gateway' => 'Paytm',
                'type' => 'CREDIT',
                'old_balance' => $user->balance,
                'new_balance' => $user->balance,
            ],
            'status' => 'PENDING',
            'utr' => null,
        ], false);

        $data = array(
            'customer_mobile' => $user->phone,
            'user_token' => env('UPI_GATEWAY_WALLET_KEY'),
            'amount' => $amount,
            'order_id' => $o,
            'redirect_url' => route('pay-registration-fee.update', base64_encode($tran->uuid)),
            'remark1' => [
                'username' => $user->username,
                'transaction_id' => $tran->uuid,
                'amount' => $amount,
                'old_balance' => $user->balance,
                'new_balance' => $user->balance,
            ],
            'remark2' => $user->username,
        );


        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Encode the data as form-urlencoded
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch);
        } else {
            $result = json_decode($response, true);
            if ($result && isset($result['status'])) {
                if ($result['status'] === true) {
                    $link = $result['result']['payment_url'];
                } else {
                    return redirect()->to('wallet')->withErrors('Failed to redirect to Payment Page.');
                }
            } else {
                return redirect()->to('wallet')->withErrors('Internal Server Error.');
            }
        }
        curl_close($ch);
        return redirect($link);
    }

    public function show($uuid)
    {
        $tran = Transaction::where('uuid', '=', base64_decode($uuid))->first();
        $user_token = env('UPI_GATEWAY_WALLET_KEY');

        $url = "https://goldenox.in/api/check-order-status";

        $data = array(
            "user_token" => $user_token,
            "order_id" => $tran->meta['order_id'],
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Encode the data as form-urlencoded
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));
        $response = curl_exec($ch);
        $data = json_decode($response, true);

        if ($data['status'] == 'SUCCESS') {
            $user = Auth::user();
            $update_tran = Transaction::find($tran->id);
            $update_tran->meta = array_merge($update_tran->meta, ['status' => 'SUCCESS', 'utr' => $data['utr']]);
            $update_tran->save();
            $user->status = 1;
            $user->save();
            return redirect()->to('dashboard')->with("data", "Welcome to the dashboard.");
        } else {
            $update_tran = Transaction::find($tran->id);
            $update_tran->meta = array_merge($update_tran->meta, ['status' => 'FAILED']);
            $update_tran->save();
            return redirect()->to('wallet')->with("message", "Payment Failed.");
        }
    }
}
