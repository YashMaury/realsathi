<?php

namespace App\Http\Controllers\Services\Forms\Vehicle;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use App\Models\Service\ServiceResponse;
use Hash;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function dl_verification(Request $request)
    {
        $request->validate([
            'dl_number' => 'required',
            'dob' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('DL Verification');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'dl_no' => $request->dl_number,
            'dob' => $request->dob
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/vehicle/dl-verification-2?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'DL Verification', [
            'dl_number' => $request->dl_number,
            'dob' => $request->dob
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }
    public function dl_pdf(Request $request)
    {
        $request->validate([
            'dl_number' => 'required',
            'dob' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('DL PDF');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'dl_no' => $request->dl_number,
            'dob' => $request->dob
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/vehicle/dl-pdf-2?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'DL PDF', [
            'dl_number' => $request->dl_number,
            'dob' => $request->dob
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }
    public function rc_verification(Request $request)
    {
        $request->validate([
            'rc_number' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('RC Verification');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'rc_no' => $request->rc_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/vehicle/rc-verification-2?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'RC Verification', [
            'rc_number' => $request->rc_number
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }
    public function rc_pdf(Request $request)
    {
        $request->validate([
            'rc_number' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('RC PDF');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'rc_no' => $request->rc_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/vehicle/rc-pdf-2?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'RC PDF', [
            'rc_number' => $request->rc_number,
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }
    public function rc_to_mobile(Request $request)
    {
        $request->validate([
            'rc_number' => 'required',
            'tpin' => 'required|digits:6'
        ]);

        $checkTransactionPin = $this->checkTransactionPin($request->tpin);
        if (!$checkTransactionPin) {
            return redirect()->back()->withErrors('Transaction pin is incorrect.');
        }
        $price = Service::getsinglePriceByServiceName('RC To Mobile');
        $checkSufficientBalance = $this->checkSufficientBalance($price);
        if (!$checkSufficientBalance) {
            return redirect()->back()->withErrors('Insuficient Wallet Balance');
        }
        $params = [
            'api_key' => env('ESAATHI_API_KEY'),
            'rc_no' => $request->rc_number
        ];
        $url = env('ESAATHI_API_DOMAIN') . "api/v1/vehicle/rc-to-mobile?" . http_build_query($params);
        $response = $this->callGetAPI($url);

        $this->storeResponseAndTransaction($response, 'RC To Mobile', [
            'rc_number' => $request->rc_number
        ]);

        if ($response->status == "Success" && $response->status_code == 200) {
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }

}
