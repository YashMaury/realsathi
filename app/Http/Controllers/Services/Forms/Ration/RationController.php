<?php

namespace App\Http\Controllers\Services\Forms\Ration;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use App\Models\Service\ServiceResponse;
use Hash;
use Illuminate\Http\Request;

class RationController extends Controller
{
    public function ration_verification(Request $request)
    {
        $request->validate([
            'ration_number' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('Ration Verification');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'ration_no' => $request->ration_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/ration/ration-verification-2?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'Ration Verification', [
            'ration_number' => $request->ration_number
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }

}
