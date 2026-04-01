<?php

namespace App\Http\Controllers\Services\Forms\Taxation;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use App\Models\Service\ServiceResponse;
use Hash;
use Illuminate\Http\Request;

class TaxationController extends Controller
{
    public function gst_verification(Request $request)
    {
        $request->validate([
            'gst_number' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('GST Verification');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'gst_no' => $request->gst_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/gst/gst-verification?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'GST Verification', [
            'gst_number' => $request->gst_number
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }

}
