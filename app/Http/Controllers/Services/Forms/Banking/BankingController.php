<?php

namespace App\Http\Controllers\Services\Forms\Banking;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use App\Models\Service\ServiceResponse;
use Hash;
use Illuminate\Http\Request;

class BankingController extends Controller
{
    public function ifsc_verification(Request $request)
    {
        $request->validate([
            'ifsc_code' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('IFSC Verification');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'ifsc_code' => $request->ifsc_code
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/bank/ifsc-verification?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'IFSC Verification', [
            'ifsc_code' => $request->ifsc_code
        ]);
        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }

}
