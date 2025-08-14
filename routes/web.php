<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\VillegeController;
use App\Http\Controllers\AganwadiController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\BeneficeryController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DemondController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AwcController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProfileController;
use Mews\Captcha\Captcha;



Route::get('/', [LoginController::class, 'index'])->name('login');
Route::get('/login', [LoginController::class, 'index']);
Route::post('/sign-in', [LoginController::class, 'login'])->name('sign.in');
Route::get('/captcha-image', [CaptchaController::class, 'getCaptcha'])->name('captcha.image');
Route::get('/demand-qr-view/{encodedId}', [DemondController::class, 'demandQRView'])->name('QR.view');
Route::get('refresh-captcha', function () {
    return response()->json(['captcha' => captcha_img('math')]);
});
Route::get('/reload-captcha', function () {
    return response()->json(['captcha' => captcha_img()]);
});




Route::group(['prefix' => 'snp', 'middleware' => ['auth']], function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/district-view', [DistrictController::class, 'index'])->name('district.view');
    Route::get('/district-create', [DistrictController::class, 'create'])->name('district.create');
    Route::post('/district-store', [DistrictController::class, 'store'])->name('district.store');

    Route::resource('/block', BlockController::class);
    Route::get('/villege-view', [VillegeController::class, 'index'])->name('villege.view');
    Route::get('/aganwadi-view', [AganwadiController::class, 'index'])->name('aganwadi.view');
    Route::get('/aganwadi-create', [AganwadiController::class, 'create'])->name('aganwadi.create');
    Route::post('/anganwadi-store', [AganwadiController::class, 'store'])->name('anganwadi.store');
    Route::get('/activity-view', [ActivityController::class, 'index'])->name('activity.view');
    Route::get('/activity-create', [ActivityController::class, 'create'])->name('activity.create');
    Route::post('/activity-store', [ActivityController::class, 'store'])->name('activity.store');
    Route::get('/beneficery-view', [BeneficeryController::class, 'index'])->name('beneficery.view');
    Route::get('/beneficery-create', [BeneficeryController::class, 'create'])->name('beneficery.create');
    Route::post('/beneficery-store', [BeneficeryController::class, 'store'])->name('beneficery.store');


    Route::resource('permissions', PermissionController::class);
    Route::get('permissions/{permissionId}/delete', [PermissionController::class, 'destroy']);
    Route::resource('roles', RoleController::class);
    Route::get('roles/{roleId}/delete', [RoleController::class, 'destroy']);
    Route::get('roles/{roleId}/give-permission', [RoleController::class, 'AddPermisstionToRole']);
    Route::put('roles/{roleId}/give-permission', [RoleController::class, 'givePermisstionToRole']);

    Route::resource('users', UserController::class);
    Route::get('supervisor', [UserController::class, 'getSupervisor'])->name('supervisor');

    Route::get('users/{userId}/delete', [UserController::class, 'destroy']);

    Route::resource('demands', DemondController::class);
    Route::get('/demand/export', [DemondController::class, 'exportDemandExcel'])->name('demand.export');
    Route::get('demands/{id}/view', [App\Http\Controllers\DemondController::class, 'view'])->name('demands.view');
    Route::get('demands/{id}/details', [App\Http\Controllers\DemandDetailController::class, 'demandDetails'])->name('demands.details');
    Route::post('demands-status', [App\Http\Controllers\DemondController::class, 'updateStatus'])->name('demandStatus');
    Route::post('demands-ingredients-store', [App\Http\Controllers\DemondController::class, 'ingredientsStore'])->name('ingredient.store');
    Route::post('upload-lab-report', [App\Http\Controllers\DemondController::class, 'uploadLabReport'])->name('upload.lab.report');
    Route::post('generate-batch', [App\Http\Controllers\DemondController::class, 'generateBatch'])->name('generate.batch');
    Route::post('dispatch', [App\Http\Controllers\DemondController::class, 'demandDispatch'])->name('dispatch');
    Route::get('view-lab-report', [App\Http\Controllers\DemondController::class, 'viewLabReport'])->name('view.lab.report');
    Route::post('cdpo-quantity-accept', [App\Http\Controllers\DemandDetailController::class, 'cdpoAcceptQuantity'])->name('demand.quantity.accept');
    Route::post('awc-quantity-accept', [App\Http\Controllers\DemandDetailController::class, 'awcAcceptQuantity'])->name('awc.quantity.accept');
    Route::post('cdpo-dispatch', [App\Http\Controllers\DemandDetailController::class, 'cdpoDispatch'])->name('demand.cdpo.dispatch');
    Route::post('fetch-lot-awc-data', [App\Http\Controllers\DemandDetailController::class, 'fetchLotAwcData'])->name('fetch-lot-awc-data');
    Route::post('awc-dispatch-beneficary', [App\Http\Controllers\DemandDetailController::class, 'awcDispatch'])->name('awc.dispatch.beneficary');
    Route::get('awc-dispatch/{id}/create', [App\Http\Controllers\DemandDetailController::class, 'awcDispatchCreate'])->name('awc.dispatch.create');
    Route::get('awc-distribute/{id}/list', [App\Http\Controllers\DemandDetailController::class, 'awcDistributeList'])->name('awc.distribute.list');


    Route::post('/get-block', [BlockController::class, 'getBlock'])->name('get.block');
    Route::post('/get-awc', [BlockController::class, 'getAwc'])->name('get.awc');
    Route::post('/get-supervisor', [BlockController::class, 'getSupervisor'])->name('get.supervisor');
    Route::post('/get-village', [BlockController::class, 'getVillage'])->name('get.village');
    Route::get('/my-address', [DemondController::class, 'index'])->name('view.demond');

    Route::resource('supplier', SupplierController::class);
    Route::resource('awc', AwcController::class);
    Route::resource('setting', SettingController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/site', [SettingController::class, 'edit'])->name('site.edit');
    Route::put('/site', [SettingController::class, 'update'])->name('site.update');

    // Route::get('/account-details',[AccountController::class,'index'])->name('account-details');
    // Route::get('/wishlist',[WishlistController::class,'index'])->name('wishlist');
    // Route::get('/remove-wishlist/{id}',[WishlistController::class,'removeWishlist'])->name('remove.wishlist');
    // Route::get('/change-password',[ChangePasswordController::class,'index'])->name('change-password');
    // Route::get('/move-to-cart/{id}',[CartController::class,'moveToCart'])->name('move.to.cart');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
});
