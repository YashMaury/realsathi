<?php

namespace App\Http\Controllers;

use App\Models\Service\Service;
use App\Models\Service\ServiceResponse;
use Hash;

abstract class Controller
{
    public function checkTransactionPin($tpin)
    {
        if (Hash::check($tpin, auth()->user()->transaction_pin)) {
            return true;
        }

        return false;
    }
    public function checkSufficientBalance($amount)
    {
        if (auth()->user()->balance >= $amount) {
            return true;
        }
        return false;
    }
    public function callGetAPI($url)
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return json_decode($response);
    }

    public function storeResponseAndTransaction($response, $serviceName, $parameters)
    {
        $store = new ServiceResponse();
        $store->user_id = auth()->user()->id;
        $store->service_id = Service::where('service', '=', $serviceName)->first()->id;
        $store->parameter = $parameters;
        $store->response_data = $response;
        $store->extras = [
            'old_balance' => auth()->user()->balance,
            'new_balance' => auth()->user()->balance - Service::getsingleAmountByServiceName($serviceName),
        ];
        $store->metadata = [
            'service_name' => $serviceName,
            'price' => Service::getsinglePriceByServiceName($serviceName),
            'commission' => Service::getsingleCommissionByServiceName($serviceName),
            'amount' => Service::getsingleAmountByServiceName($serviceName),
            'price_in_words' => $this->numberToWords(Service::getsinglePriceByServiceName($serviceName)),
            'commission_in_words' => $this->numberToWords(Service::getsingleCommissionByServiceName($serviceName)),
            'amount_in_words' => $this->numberToWords(Service::getsingleAmountByServiceName($serviceName)),
        ];
        $store->application_no = $response->application_no ?? 'Failed';
        $store->status_code = 200;
        $store->save();


        if ($response->status == "Success" && $response->status_code == 200) {
            auth()->user()->withdraw($store->metadata['amount'], [
                'type' => 'service-payment',
                'service' => $serviceName,
                'order_id' => $store->application_no,
                'meta' => [
                    'amount' => $store->metadata['amount'],
                    'method' => 'WALLET',
                    'gateway' => 'WALLET',
                    'type' => 'DEBIT',
                    'old_balance' => auth()->user()->balance,
                    'new_balance' => auth()->user()->balance - $store->metadata['amount'],
                    'response_id' => $store->id,
                    'service_id' => $store->service_id,
                ],
                'status' => 'SUCCESS',
                'utr' => null,
            ]);
            return redirect()->back()->with('message', $response->message);
        } else {
            return redirect()->back()->withErrors($response->message);
        }
    }

    public function numberToWords($num)
    {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
        $teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        $scales = ['', 'Thousand', 'Lakh', 'Crore'];

        if ($num == 0)
            return 'Zero';
        if ($num < 0)
            return 'Minus ' . $this->numberToWords(abs($num));

        $parts = [];
        $scaleIndex = 0;

        while ($num > 0 && $scaleIndex < count($scales)) {
            $divisor = $scaleIndex === 0 ? 1000 : 100;
            $remainder = $num % $divisor;
            $num = floor($num / $divisor);

            if ($remainder > 0) {
                $part = '';
                if ($remainder >= 100) {
                    $part = $ones[floor($remainder / 100)] . ' Hundred';
                    $remainder %= 100;
                    if ($remainder > 0)
                        $part .= ' ';
                }
                if ($remainder >= 20) {
                    $part .= $tens[floor($remainder / 10)];
                    if ($remainder % 10 > 0)
                        $part .= ' ' . $ones[$remainder % 10];
                } elseif ($remainder >= 10) {
                    $part .= $teens[$remainder - 10];
                } elseif ($remainder > 0) {
                    $part .= $ones[$remainder];
                }
                if (!empty($scales[$scaleIndex]))
                    $part .= ' ' . $scales[$scaleIndex];
                array_unshift($parts, $part);
            }
            $scaleIndex++;
        }

        return trim(implode(' ', $parts)) . ' Rupees Only';
    }
}
