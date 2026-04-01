<?php
use App\Models\Service\Service;
use App\Models\Service\ServiceResponse;
use Illuminate\Support\Facades\Route;

function getServiceResponsesByName($serviceName)
{
    $service = Service::where('service', '=', $serviceName)->first();

    if (!$service) {
        return collect(); // empty collection if service not found
    }

    if (auth()->user()->hasAnyRole('Admin')) {
        return ServiceResponse::where('service_id', '=', $service->id)
            ->latest()
            ->get();
    } else {
        return ServiceResponse::where('service_id', '=', $service->id)
            ->where('user_id', '=', auth()->user()->id)
            ->latest()
            ->get();
    }
}

Route::middleware(['auth', 'verified', 'paid'])->group(function () {
    Route::prefix('reports')->group(function () {
        Route::prefix('pan')->group(function () {
            Route::get('aadhaar-to-pan', fn() => view('services.lists.pan.aadhaar-to-pan', ['response' => getServiceResponsesByName('Aadhaar To Pan')]));
            Route::get('gst-to-pan', fn() => view('services.lists.pan.gst-to-pan', ['response' => getServiceResponsesByName('GST To Pan')]));
            Route::get('pan-verification', fn() => view('services.lists.pan.pan-verification', ['response' => getServiceResponsesByName('Pan Verification')]));
        });
        Route::prefix('ration')->group(function () {
            Route::get('ration-verification', fn() => view('services.lists.ration.ration-verification', ['response' => getServiceResponsesByName('Ration Verification')]));
        });
        Route::prefix('taxation')->group(function () {
            Route::get('gst-verification', fn() => getServiceResponsesByName('GST Verification'));
        });
        Route::prefix('vehicle')->group(function () {

        });
        Route::prefix('banking')->group(function () {
            Route::get('ifsc-verification', fn() => getServiceResponsesByName('IFSC Verification'));
        });
        Route::prefix('voter')->group(function () {

        });
        Route::prefix('bill-payment')->group(function () {

        });
        Route::prefix('aadhaar')->group(function () {

        });
    });
});