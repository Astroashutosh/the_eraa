<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterByApiController;
use App\Http\Controllers\Api\ReactController;

use App\Http\Controllers\Api\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::middleware('restrict.origin')->group(function () {

Route::post('registration_simple', [RegisterByApiController::class,'registration_simple']);
Route::post('registration', [RegisterByApiController::class,'registration']);
Route::post('test', [RegisterByApiController::class,'test']);
Route::post('login', [RegisterByApiController::class,'login']);
Route::post('login_with_otp', [RegisterByApiController::class,'login_with_otp']);
Route::post('checkUsername', [RegisterByApiController::class,'checkUsername']);
Route::post('all_packages', [ReactController::class,'all_packages']);
Route::post('buy_package', [ReactController::class,'buy_package']);
Route::post('user_wallet_balance', [ReactController::class,'user_wallet_balance']);
Route::post('reports', [ReactController::class,'reports']);
Route::post('binary_tree', [ReactController::class,'binary_tree']);
Route::post('upload_kyc_details', [ReactController::class,'upload_kyc_details']);
Route::post('send_otp_for_registration', [ReactController::class,'send_otp_for_registration']);



Route::post('roiBonus', [ReportController::class,'roiBonus']);
Route::post('transation', [ReportController::class,'transation']);
 Route::post('storeticket', [ReportController::class,'store_ticket']);
Route::post('myreferrals', [ReportController::class,'myreferrals']);
Route::post('pack_order', [ReportController::class,'pack_order']);
 Route::post('withdraw', [ReportController::class,'withdraw']);
 Route::post('withdraw_history', [ReportController::class,'withdraw_history']);
 Route::post('dashboard_data', [ReportController::class,'dashboard_data']);
 Route::post('/password/send-otp', [ReportController::class, 'sendOtp']);
 Route::post('update_password', [ReportController::class,'updatepassword']);
 Route::post('support', [ReportController::class,'support']);
 Route::post('user_data', [ReportController::class,'userData']);
Route::post('/2fa-toggle', [ReportController::class, 'toggle2FA']);
Route::post('withdrawRequest', [ReportController::class,'storeWithdraw']);
 Route::get('/general-settings', [ReportController::class, 'getGeneralSettings']);
Route::post('/kyc-request', [ReportController::class, 'getKycRequest']);
Route::get('/qna-list', [ReportController::class, 'getquestions']);

});