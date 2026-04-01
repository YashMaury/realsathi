<?php

namespace App\Http\Controllers\Services\Forms\Pan;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use App\Models\Service\ServiceResponse;
use Hash;
use Illuminate\Http\Request;

class PanController extends Controller
{
    public function aadhaar_to_pan(Request $request)
    {
        $request->validate([
            'aadhaar_number' => 'required|digits:12',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('Aadhaar To Pan');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'aadhaar_no' => $request->aadhaar_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/pan/aadhaar-to-pan?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'Aadhaar To Pan', [
            'aadhaar_number' => $request->aadhaar_number
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }
    public function gst_to_pan(Request $request)
    {
        $request->validate([
            'gst_number' => 'required|max:15',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('GST To Pan');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'gst_no' => $request->gst_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/pan/gst-to-pan?" . http_build_query($params);

        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'GST To Pan', [
            'gst_number' => $request->gst_number
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }
    public function pan_verification(Request $request)
    {
        $request->validate([
            'pan_number' => 'required|max:10',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('Pan Verification');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'pan_no' => $request->pan_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/pan/pan-verification?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'Pan Verification', [
            'pan_number' => $request->pan_number
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }
    public function new_nsdl_pan(Request $request)
    {
        $request->validate([
            'mobile_number' => 'required|max:10',
            'mode' => 'required|in:EKYC,ESIGN',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('New NSDL Pan');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'mobile_no' => $request->mobile_number,
            'mode' => $request->mode
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/pan/new-nsdl-pan?" . http_build_query($params);
        $response = $this->callGetAPI($url);
        $this->storeResponseAndTransaction($response, 'New NSDL Pan', [
            'mobile_number' => $request->mobile_number,
            'mode' => $request->mode
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->away('https://esaathi.in/api/v1/pan/nsdl-pan-redirect/' . $response->application_no);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }
}
