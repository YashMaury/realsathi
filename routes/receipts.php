<?php
use App\Models\Service\Service;
use App\Models\Service\ServiceResponse;
use Illuminate\Support\Facades\Route;

function getServiceResponsesDetailsByApplicationNo($id)
{
    return ServiceResponse::where('application_no', '=', base64_decode($id))->first();
}

Route::middleware(['auth', 'verified', 'paid'])->group(function () {
    Route::prefix('receipts')->group(function () {
        Route::prefix('pan')->group(function () {
            Route::get('aadhaar-to-pan/{id}', fn($id) => view('services.receipts.pan.aadhaar-to-pan', ['response' => getServiceResponsesDetailsByApplicationNo($id)]));
            Route::get('gst-to-pan/{id}', fn($id) => view('services.receipts.pan.gst-to-pan', ['response' => getServiceResponsesDetailsByApplicationNo($id)]));
            Route::get('pan-verification/{id}', fn($id) => view('services.receipts.pan.pan-verification', ['response' => getServiceResponsesDetailsByApplicationNo($id)]));
        });
        Route::prefix('ration')->group(function () {
            Route::get('ration-verification/{id}', fn($id) => view('services.receipts.ration.ration-verification', ['response' => getServiceResponsesDetailsByApplicationNo($id)]));
            Route::get('aadhaar-to-ration/{id}', fn($id) => view('services.receipts.ration.aadhaar-to-ration', ['response' => getServiceResponsesDetailsByApplicationNo($id)]));
            Route::get('aadhaar-to-ration-pdf/{id}', fn($id) => view('services.receipts.ration.aadhaar-to-ration-pdf', ['response' => getServiceResponsesDetailsByApplicationNo($id)]));
            Route::get('ration-pdf/{id}', fn($id) => view('services.receipts.ration.ration-pdf', ['response' => getServiceResponsesDetailsByApplicationNo($id)]));
        });
        Route::prefix('taxation')->group(function () {
            Route::get('gst-verification/{id}', fn($id) => view('services.receipts.taxation.gst-verification', ['response' => getServiceResponsesDetailsByApplicationNo($id)]));
        });
        Route::prefix('vehicle')->group(function () {

        });
        Route::prefix('banking')->group(function () {
            Route::get('ifsc-verification/{id}', fn($id) => view('services.receipts.banking.ifsc-verification', ['response' => getServiceResponsesDetailsByApplicationNo($id)]));
        });
        Route::prefix('voter')->group(function () {

        });
        Route::prefix('bill-payment')->group(function () {

        });
        Route::prefix('aadhaar')->group(function () {

        });
    });
});