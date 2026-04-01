<?php
use App\Models\Service\Service;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'paid'])->group(function () {
    Route::prefix('services')->group(function () {
        Route::prefix('pan')->group(function () {
            Route::get('aadhaar-to-pan', fn() => view('services.forms.pan.aadhaar-to-pan', ['pricing' => Service::getsinglePriceByServiceName('Aadhaar To Pan'), 'response' => Service::getServiceResponsesByName('Aadhaar To Pan')]));
            Route::get('gst-to-pan', fn() => view('services.forms.pan.gst-to-pan', ['pricing' => Service::getsinglePriceByServiceName('GST To Pan'), 'response' => Service::getServiceResponsesByName('GST To Pan')]));
            Route::get('pan-verification', fn() => view('services.forms.pan.pan-verification', ['pricing' => Service::getsinglePriceByServiceName('Pan Verification'), 'response' => Service::getServiceResponsesByName('Pan Verification')]));
            Route::get('new-nsdl-pan', fn() => view('services.forms.pan.new-nsdl-pan', ['pricing' => Service::getsinglePriceByServiceName('New NSDL Pan'), 'response' => Service::getServiceResponsesByName('New NSDL Pan')]));
            Route::get('nsdl-pan-correction', fn() => view('services.forms.pan.nsdl-pan-correction', ['pricing' => Service::getsinglePriceByServiceName('NSDL Pan Correction'), 'response' => Service::getServiceResponsesByName('NSDL Pan Correction')]));
        });
        Route::prefix('ration')->group(function () {
            Route::get('ration-verification', fn() => view('services.forms.ration.ration-verification', ['pricing' => Service::getsinglePriceByServiceName('Ration Verification'), 'response' => Service::getServiceResponsesByName('Ration Verification')]));
            Route::get('ration-pdf', fn() => view('services.forms.ration.ration-pdf', ['pricing' => Service::getsinglePriceByServiceName('Ration PDF'), 'response' => Service::getServiceResponsesByName('Ration PDF')]));
            Route::get('aadhaar-to-ration', fn() => view('services.forms.ration.aadhaar-to-ration', ['pricing' => Service::getsinglePriceByServiceName('Aadhaar To Ration'), 'response' => Service::getServiceResponsesByName('Aadhaar To Ration')]));
            Route::get('aadhaar-to-ration-pdf', fn() => view('services.forms.ration.aadhaar-to-ration-pdf', ['pricing' => Service::getsinglePriceByServiceName('Aadhaar To Ration PDF'), 'response' => Service::getServiceResponsesByName('Aadhaar To Ration PDF')]));
        });
        Route::prefix('vehicle')->group(function () {
            Route::get('dl-verification', fn() => view('services.forms.vehicle.dl-verification', ['pricing' => Service::getsinglePriceByServiceName('DL Verification'), 'response' => Service::getServiceResponsesByName('DL Verification')]));
            Route::get('rc-verification', fn() => view('services.forms.vehicle.rc-verification', ['pricing' => Service::getsinglePriceByServiceName('RC Verification'), 'response' => Service::getServiceResponsesByName('RC Verification')]));
            Route::get('rc-to-mobile', fn() => view('services.forms.vehicle.rc-to-mobile', ['pricing' => Service::getsinglePriceByServiceName('RC To Mobile'), 'response' => Service::getServiceResponsesByName('RC To Mobile')]));
            Route::get('dl-pdf', fn() => view('services.forms.vehicle.dl-pdf', ['pricing' => Service::getsinglePriceByServiceName('DL PDF'), 'response' => Service::getServiceResponsesByName('DL PDF')]));
            Route::get('rc-pdf', fn() => view('services.forms.vehicle.rc-pdf', ['pricing' => Service::getsinglePriceByServiceName('RC PDF'), 'response' => Service::getServiceResponsesByName('RC PDF')]));
        });
        Route::prefix('banking')->group(function () {
            Route::get('ifsc-verification', fn() => view('services.forms.banking.ifsc-verification', ['pricing' => Service::getsinglePriceByServiceName('IFSC Verification'), 'response' => Service::getServiceResponsesByName('IFSC Verification')]));
        });
        Route::prefix('taxation')->group(function () {
            Route::get('gst-verification', fn() => view('services.forms.taxation.gst-verification', ['pricing' => Service::getsinglePriceByServiceName('GST Verification'), 'response' => Service::getServiceResponsesByName('GST Verification')]));
        });
        Route::prefix('voter')->group(function () {
        });
        Route::prefix('aadhaar')->group(function () {
            Route::get('pan-to-aadhaar', fn() => view('services.forms.aadhaar.pan-to-aadhaar', ['pricing' => Service::getsinglePriceByServiceName('PAN To Aadhaar'), 'response' => Service::getServiceResponsesByName('PAN To Aadhaar')]));
            Route::get('ration-to-aadhaar', fn() => view('services.forms.aadhaar.ration-to-aadhaar', ['pricing' => Service::getsinglePriceByServiceName('Ration To Aadhaar'), 'response' => Service::getServiceResponsesByName('Ration To Aadhaar')]));
        });
    });
    Route::prefix('services')->group(function () {
        Route::prefix('pan')->group(function () {
            Route::post('aadhaar-to-pan', [App\Http\Controllers\Services\Forms\Pan\PanController::class, 'aadhaar_to_pan'])->name('aadhaar-to-pan');
            Route::post('gst-to-pan', [App\Http\Controllers\Services\Forms\Pan\PanController::class, 'gst_to_pan'])->name('gst-to-pan');
            Route::post('pan-verification', [App\Http\Controllers\Services\Forms\Pan\PanController::class, 'pan_verification'])->name('pan-verification');
            Route::post('new-nsdl-pan', [App\Http\Controllers\Services\Forms\Pan\PanController::class, 'new_nsdl_pan'])->name('new-nsdl-pan');
        });
        Route::prefix('ration')->group(function () {
            Route::post('ration-verification', [App\Http\Controllers\Services\Forms\Ration\RationController::class, 'ration_verification'])->name('ration-verification');
            Route::post('ration-pdf', [App\Http\Controllers\Services\Forms\Ration\RationController::class, 'ration_pdf'])->name('ration-pdf');
            Route::post('aadhaar-to-ration', [App\Http\Controllers\Services\Forms\Ration\RationController::class, 'aadhaar_to_ration'])->name('aadhaar-to-ration');
            Route::post('aadhaar-to-ration-pdf', [App\Http\Controllers\Services\Forms\Ration\RationController::class, 'aadhaar_to_ration_pdf'])->name('aadhaar-to-ration-pdf');
        });
        Route::prefix('vehicle')->group(function () {
            Route::post('dl-verification', [App\Http\Controllers\Services\Forms\Vehicle\VehicleController::class, 'dl_verification'])->name('dl-verification');
            Route::post('rc-verification', [App\Http\Controllers\Services\Forms\Vehicle\VehicleController::class, 'rc_verification'])->name('rc-verification');
            Route::post('dl-pdf', [App\Http\Controllers\Services\Forms\Vehicle\VehicleController::class, 'dl_pdf'])->name('dl-pdf');
            Route::post('rc-pdf', [App\Http\Controllers\Services\Forms\Vehicle\VehicleController::class, 'rc_pdf'])->name('rc-pdf');
            Route::post('rc-to-mobile', [App\Http\Controllers\Services\Forms\Vehicle\VehicleController::class, 'rc_to_mobile'])->name('rc-to-mobile');
        });
        Route::prefix('banking')->group(function () {
            Route::post('ifsc-verification', [App\Http\Controllers\Services\Forms\Banking\BankingController::class, 'ifsc_verification'])->name('ifsc-verification');
        });
        Route::prefix('taxation')->group(function () {
            Route::post('gst-verification', [App\Http\Controllers\Services\Forms\Taxation\TaxationController::class, 'gst_verification'])->name('gst-verification');
        });
        Route::prefix('voter')->group(function () {
        });
        Route::prefix('aadhaar')->group(function () {
            Route::post('pan-to-aadhaar', [App\Http\Controllers\Services\Forms\Aadhaar\AadhaarController::class, 'pan_to_aadhaar'])->name('pan-to-aadhaar');
            Route::post('ration-to-aadhaar', [App\Http\Controllers\Services\Forms\Aadhaar\AadhaarController::class, 'ration_to_aadhaar'])->name('ration-to-aadhaar');
        });
    });
});