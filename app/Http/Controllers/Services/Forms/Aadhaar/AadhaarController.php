<?php

namespace App\Http\Controllers\Services\Forms\Aadhaar;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use App\Models\Service\ServiceResponse;
use Hash;
use Illuminate\Http\Request;

class AadhaarController extends Controller
{
    public function pan_to_aadhaar(Request $request)
    {
        $request->validate([
            'pan_number' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('PAN To Aadhaar');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'pan_no' => $request->pan_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/aadhaar/pan-to-aadhaar?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'PAN To Aadhaar', [
            'pan_number' => $request->pan_number
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }
    public function ration_to_aadhaar(Request $request)
    {
        $request->validate([
            'ration_number' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('Ration To Aadhaar');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'ration_no' => $request->ration_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/aadhaar/ration-to-aadhaar?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'Ration To Aadhaar', [
            'ration_number' => $request->ration_number
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }

}
