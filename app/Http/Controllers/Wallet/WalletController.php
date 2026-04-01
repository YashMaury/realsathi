<?php

namespace App\Http\Controllers\Wallet;

use App\Http\Controllers\Controller;
use Auth;
use Bavix\Wallet\Models\Transaction;
use Hash;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('wallet_id', '=', auth()->user()->wallet->id)
            ->where('meta->type', '=', 'wallet-topup')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('wallet.index', compact('transactions'));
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
            $user->confirm($tran);
            // $user->notify(new DepositSuccessful($data['amount']));
            $update_tran = Transaction::find($tran->id);
            $update_tran->meta = array_merge($update_tran->meta, ['status' => 'SUCCESS', 'utr' => $data['utr']]);
            $update_tran->save();
            return redirect()->to('wallet')->with("data", "Amount added successfuly.");
        } else {
            $update_tran = Transaction::find($tran->id);
            $update_tran->meta = array_merge($update_tran->meta, ['status' => 'FAILED']);
            $update_tran->save();
            return redirect()->to('wallet')->with("message", "Payment Failed.");
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            "amount" => "required",
            "tpin" => "required",
        ]);

        $user = Auth::user();
        if (Hash::check($request->tpin, $user->transaction_pin)) {
            $api_url = 'https://goldenox.in/api/create-order';
            $o = rand(000000, 9999999);
            $tran = $user->deposit($request->amount, [
                'type' => 'wallet-topup',
                'service' => 'Wallet Topup',
                'order_id' => $o,
                'meta' => [
                    'amount' => $request->amount,
                    'method' => 'UPI',
                    'gateway' => $request->input('method'),
                    'type' => 'CREDIT',
                    'old_balance' => $user->balance,
                    'new_balance' => $user->balance + $request->amount,
                ],
                'status' => 'PENDING',
                'utr' => null,
            ], false);

            $data = array(
                'customer_mobile' => $user->phone,
                'user_token' => env('UPI_GATEWAY_WALLET_KEY'),
                'amount' => $request->amount,
                'order_id' => $o,
                'redirect_url' => route('wallet.update', base64_encode($tran->uuid)),
                'remark1' => [
                    'username' => $user->username,
                    'transaction_id' => $tran->uuid,
                    'amount' => $request->amount,
                    'old_balance' => $user->balance,
                    'new_balance' => $user->balance + $request->amount,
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
        } else {
            return redirect()->to('wallet')->withErrors('Transaction Pin mismatch.');
        }

    }
}
