<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;   
use App\Http\Controllers\CouponController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\MailController; 
use App\Http\Controllers\CronController; 
use App\Http\Controllers\FrontController;
use App\Http\Controllers\TwilioSMSController;
use App\Http\Controllers\UserPinController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CoinpaymentsController; 
use App\Http\Controllers\PaymentController; 
use App\Http\Controllers\GuestController; 
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\GameController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Route::get('/', function () {
//    phpinfo();
// });
 


Route::get('loginmanual', [LoginController::class, 'loginmanual'])->name('loginmanual');




 Route::get('wallet',[HomeController::class,'wallet'])->name('wallet');


Route::view('terms','manage/front/terms-and-conditions')->name('terms');
Route::view('privacy','manage/front/privacy')->name('privacy');

 Route::view('demo','demo');

Route::get('/check',function(){

echo "check";
});
Route::get('/clear',function(){
   Artisan::call('cache:clear');
   Artisan::call('view:clear');
   Artisan::call('config:cache');
   Artisan::call('route:clear');
});


Auth::routes();
Route::get('detect', function()
{
 $agent = new \Jenssegers\Agent\Agent;
 $result = $agent;
 dd($result);
});


Route::get('login_test', [LoginController::class, 'login_test'])->name('login_test');
Route::post('login_test_post', [LoginController::class, 'login_test_post'])->name('login_test_post');

Route::post('loginbypost', [LoginController::class, 'login'])->name('loginbypost');



Route::get('loginbyme', [LoginController::class, 'loginbyme'])->name('loginbyme');


//Route::get('registerbyme', [LoginController::class, 'registerbyme'])->name('registerbyme');




Route::post('loginByWeb3', [LoginController::class, 'loginByWeb3'])->name('loginByWeb3');

Route::post('/register/validate', [RegisterController::class, 'validateBeforeRegister'])
    ->name('register.validate');
       Route::post('/package/validate', [HomeController::class, 'validate_package'])
    ->name('package.validate');

Route::get('paynow', [PaymentController::class,'payment_pay']);
Route::post('pay/notify', [PaymentController::class,'notification'])->withoutMiddleware('csrf');
Route::post('pay/callback', [PaymentController::class,'callback'])->withoutMiddleware('csrf');
//Route::get('payment/cancel', [PaymentController::class,'return']);
Route::get('payment/cancel', [PaymentController::class,'notification'])->withoutMiddleware('csrf');


Route::post('payment/confirmation', [RegisterController::class,'pay_success']);
Route::get('payment/cancel', [RegisterController::class,'payment_cancel']);




Route::get('/otp-step',  [LoginController::class, 'otp_step_verify']);
Route::post('/verify/otp',  [LoginController::class, 'loginWithOtp'])->name('verify.otp');
Route::post('/otp/resend',  [LoginController::class, 'otp_resend'])->name('otp.resend');
Route::post('leave-message',  [FrontController::class, 'leave_message']); 
/**********forget password start******/
// Route::get('/forget-password',  [ForgotPasswordController::class, 'showForgetPasswordForm']);
Route::post('send-reset-password-link', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('send.reset.pass.link');  
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset_password_get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

//Route::get('index_new', [FrontController::class, 'index_new']);
//Route::get('/job', [CronController::class, 'createNewAccount']);
//Route::get('/turnover',[CronController::class,'company_turnover']);
Route::get('/core1', [CronController::class, 'testJob']);
//Route::post('/saveform', [CronController::class, 'saveform']);   
//Route::get('/', [FrontController::class, 'index'])->name('home');
Route::group(['middleware' => 'web'], function() {
//Route::get('/', [FrontController::class, 'index'])->name('home');
//Route::get('product_details00', [FrontController::class, 'ProductDetail']);
//Route::get('about-us', [FrontController::class, 'about_us']);
//Route::get('contact-us', [FrontController::class, 'contact_us']);
//Route::get('service-portal', [FrontController::class, 'service_portal']);
Route::get('blog_details', [FrontController::class, 'BlogDetails']);
Route::get('return_exchange', [FrontController::class, 'ReturnExchange']);
Route::get('shipping_delivery', [FrontController::class, 'ShippingDelivery']);


 Route::get('/register/{sponsor_id}', [RegisterController::class,'showRegistrationWithReferralLink'])->name('user.register');


Route::post('/next-ads', [FrontController::class, 'next_advertisement'])->name('show.next.ads');


Route::get('career', [FrontController::class, 'career']);
Route::get('services', [FrontController::class, 'services']);
Route::get('faqs', [FrontController::class, 'faqs']);
Route::get('team', [FrontController::class, 'our_team']);
Route::get('projects', [FrontController::class, 'our_projects']);
Route::get('privacy-policy',[FrontController::class,'privacy_policy']);
Route::get('terms-and-conditions',[FrontController::class,'terms']);
Route::get('returns-policy',[FrontController::class,'returns_policy']);
 Route::get('/my-account', [LoginController::class, 'my_account']);
 Route::get('/showloginForm', [LoginController::class, 'showLoginForm'])->name('user.login');
 Route::get('/magic-login/{username}', [LoginController::class, 'showMagicLoginForm']);
 Route::post('/magic/login', [LoginController::class, 'magicLogin'])->name('magic.login');
  
  Route::get('/backoffice/login', [LoginController::class, 'showAdminLoginForm']);
 Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('admin.login');

 Route::post('/get/ref/id', [RegisterController::class,'getRefId'])->name('get.ref.id');

  Route::get('check_account', [RegisterController::class,'check_account'])->name('check_account');

 Route::post('/get/pos', [RegisterController::class,'getPosition'])->name('get.user.position');

 Route::get('/verify-account', [Controller::class,'authorization']);
 Route::post('/resend/otp', [Controller::class,'ResendEmail'])->name('verification.resend');
 Route::get('/send', [RegisterController::class,'sendTest']);
 Route::get('/membership-activation', [Controller::class,'membership_expired'])->name('membership.expired');

//  Route::get('/update-password', [Controller::class, 'update_password']);
//Route::post('/update-passwords', [Controller::class, 'updatepassword']);
 Route::get('/verify/{token}', [RegisterController::class,'VerifyEmail'])->name('verify');
  Route::post('/send/register/otp', [RegisterController::class,'sendRegitrationOtp'])->name('send.register.otp');
  Route::post('/check/phone_no', [RegisterController::class,'check_phone_no'])->name('verify.phone.no');
  Route::post('/check/username', [RegisterController::class,'check_username'])->name('verify.username');

Route::post('cp/ipn', [CoinpaymentsController::class,'handleIPN']);


/***********************eStore******************************/

Route::get('profile-setting', [SiteController::class,'profile'])->name('user.profile-setting');

Route::get('payment/history', [SiteController::class,'depositHistory'])->name('user.deposit.history');

Route::get('/', [SiteController::class,'index'])->name('home');


// Route::get('/', [FrontController::class, 'index'])->name('home');
//Route::get('product_details89', [FrontController::class, 'ProductDetail'])->name('product_details');

  //show about
Route::get('about-us', [FrontController::class, 'show_about_us'])->name('about-us');

Route::get('contact-us', [FrontController::class, 'contact_us']);
Route::get('legal-document', [FrontController::class, 'legal_document']);
// Route::view('legal-document','legal_document');
  //contact-save
  Route::post('contact-store', [FrontController::class, 'contact_store']);

Route::get('gallery', [FrontController::class, 'Gallery']);
Route::get('blogs', [FrontController::class, 'Blogs']);
Route::get('download', [FrontController::class, 'Download']);
Route::get('video', [FrontController::class, 'Video']);
Route::get('bath_soap', [FrontController::class, 'BathSoap']);
Route::get('service-portal', [FrontController::class, 'service_portal'])->name('service-portal');
Route::get('print/{order}', [SiteController::class,'printInvoice'])->name('print.invoice');

Route::get('/contact', [SiteController::class,'contact'])->name('contact');
Route::get('/about', [SiteController::class,'aboutUs'])->name('about_us');
Route::post('/contact', [SiteController::class,'contactSubmit'])->name('contact.send');
Route::get('/change/{lang?}', [SiteController::class,'changeLanguage'])->name('lang');

Route::get('packages', [SiteController::class,'packList'])->name('packages'); 
Route::get('pack/filter', [SiteController::class,'packList'])->name('pack.filter');
Route::get('pack/detail/{id}/{slug}/', [SiteController::class,'pack_details'])->name('pack.detail'); 


Route::get('products', [SiteController::class,'products'])->name('products'); 
Route::get('products/filter', [SiteController::class,'products'])->name('products.filter');
Route::get('product/details/{id}/{order_id?}', [SiteController::class,'productDetails'])->name('product.details');
Route::get('product/detail/{id}/{slug}/', [SiteController::class,'productDetails'])->name('product.detail');

Route::get('product/get-stock-by-variant/', [SiteController::class,'getStockByVariant'])->name('product.get-stock-by-variant');
Route::get('product/get-image-by-variant/', [SiteController::class,'getImageByVariant'])->name('product.get-image-by-variant');

Route::get('/products/search/', [SiteController::class,'productSearch'])->name('product.search');
Route::get('/products/search/{perpage?}', [SiteController::class,'productSearch'])->name('product.search.filter');
Route::post('/products/search_ajax/', [SiteController::class,'productSearchAjax'])->name('product.search.ajax');

Route::get('product/load_review', [SiteController::class,'loadMore'])->name('product_review.load_more');


Route::get('category/{id}/{slug}', [SiteController::class,'productsByCategory'])->name('products.category');
Route::get('category/filter/{id}/{slug}', [SiteController::class,'productsByCategory'])->name('category.filter')->where('id', '[0-9]+');
Route::get('categories', [SiteController::class,'categories'])->name('categories');


Route::get('brands', [SiteController::class,'brands'])->name('brands');
Route::get('brands/{id}/{slug}', [SiteController::class,'productsByBrand'])->name('products.brand')->where('id', '[0-9]+');
Route::get('brands/filter/{id}/{slug}', [SiteController::class,'productsByBrand'])->name('brands.filter')->where('id', '[0-9]+');

Route::get('track_order', [SiteController::class,'trackOrder'])->name('orderTrack');
Route::post('track_order', [SiteController::class,'getOrderTrackData'])->name('order-track');


//Pages
Route::get('faqs/', [SiteController::class,'faqs'])->name('faqs');
Route::get('demo-category', [SiteController::class,'DemoCategory']);
Route::get('stationery', [SiteController::class,'Stationery']);
Route::get('lifestyle', [SiteController::class,'Lifestyle']);

Route::get('/pro/{id}/{slug}', [SiteController::class,'page'])->name('pages');
Route::get('terms-conditions/', [SiteController::class,'termsConditions'])->name('terms-conditions');
Route::get('returns-exchanges/', [SiteController::class,'returnsExchanges'])->name('returns-exchanges');
Route::get('shipping-delivery/', [SiteController::class,'shippingDelivery'])->name('shipping-delivery');
Route::get('quick-view/', [SiteController::class,'quickView'])->name('quick-view');

Route::get('placeholder/image/{size}', [SiteController::class,'placeholderImage'])->name('placeholder.image');


//Compare
Route::get('add_to_compare/', [SiteController::class,'addTocompare'])->name('add-to-compare');
Route::get('get-compare-data/', [SiteController::class,'getCompare'])->name('get-compare-data');
Route::get('compare/', [SiteController::class,'compare'])->name('compare');
Route::post('remove_from_compare/{id}', [SiteController::class,'removeFromcompare'])->name('del-from-compare');

//Subscription


Route::post('/subscribe', [SiteController::class,'addSubscriber'])->name('subscribe');

// Route::group(['middleware' => 'user-access'], function() {
//Cart\
Route::post('add_to_cart/', [CartController::class,'addToCart'])->name('add-to-cart');  
Route::get('get_cart/', [CartController::class,'getCart'])->name('get-cart-data');
Route::get('get_cart-total/', [CartController::class,'getCartTotal'])->name('get-cart-total');

Route::get('mycart/', [CartController::class,'shoppingCart'])->name('shopping-cart');
// ->middleware('auth');
// });

Route::post('check-pin', [CartController::class, 'check_unused_pin'])->name('check.pin');
 
Route::get('order-status/{order_id}', [OrderController::class, 'OrderStatus']);
Route::get('payment-status/{order_id}', [OrderController::class, 'PaymentStatus']);


//->middleware('auth')
// Route::get('buy-pack-now/{id}', [CartController::class,'buypackage'])->name('buy.pack.now');
// Route::post('confirm/pack/order', [OrderController::class,'confirmPackOrder'])->name('user.confirm_pack');



Route::post('/fetch-state', [CartController::class, 'fetchState']);
 Route::post('/fetch-citys', [CartController::class, 'fetchCity']);
 

//Route::get('checkout/', [CartController::class,'checkout'])->name('user.checkout')->middleware('auth');
 Route::get('checkout/', [CartController::class,'checkout'])->name('user.checkout');
Route::post('/checkout/{type}', [OrderController::class,'confirmOrder'])->name('user.checkout-to-payment');

//->middleware('auth')

Route::post('apply_coupon/', [CouponController::class,'applyCoupon'])->name('applyCoupon');
Route::post('remove_coupon/', [CouponController::class,'removeCoupon'])->name('removeCoupon');
Route::post('remove_cart_item/{id}', [CartController::class,'removeCartItem'])->name('remove-cart-item');

Route::post('update_cart_item/{id}', [CartController::class,'updateCartItem'] )->name('update-cart-item');

//Wishlist
Route::get('add_to_wishlist/', [WishlistController::class,'addToWishList'])->name('add-to-wishlist');
Route::get('get_wishlist_data/', [WishlistController::class,'getWsihList'])->name('get-wishlist-data');

Route::get('get_wishlist_total/', [WishlistController::class,'getWsihListTotal'])->name('get-wishlist-total');

Route::get('wishlist/', [WishlistController::class,'wishList'])->name('wishlist');
Route::get('wishlist/remove/{id}', [WishlistController::class,'removeFromwishList'])->name('removeFromWishlist')->where('id', '[0-9]+');;

//Compare
Route::get('add_to_compare/', [SiteController::class,'addTocompare'])->name('addToCompare');
Route::get('get_compare_data/', [SiteController::class,'getCompare'])->name('get-compare-data');
Route::get('compare/', [SiteController::class,'compare'])->name('compare');
Route::post('remove_from_compare/{id}', [SiteController::class,'removeFromcompare'])->name('del-from-compare');






});


/*------------------------------------------
--------------------------------------------
All Normal Users Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:user'])->group(function () {


Route::get('stake',[GameController::class,'stake'])->name('stake');
Route::post('place_bet',[GameController::class,'place_bet'])->name('place_bet');
Route::post('open_box',[GameController::class,'open_box'])->name('open_box');
Route::post('get_last_stake',[GameController::class,'get_last_stake'])->name('get_last_stake');
Route::post('cashout',[GameController::class,'cashout'])->name('cashout');
Route::get('/ajax_game_history', [GameController::class, 'ajax_game_history'])->name('ajax_game_history');



Route::get('/storeclaimhistory', [HomeController::class,'storeclaimhistory'])->name('storeclaimhistory');



 Route::get('/membership-success', [HomeController::class,'membership_success'])->name('membership.success'); 
 // Route::get('/home', [HomeController::class, 'index'])->name('home');
  Route::get('/home', [HomeController::class, 'index'])->name('user.home');
 Route::post('/get/revenue/chart', [HomeController::class, 'revenue_chart'])->name('get.revenue.chart');
 // Start Chat route 
 // chat
Route::get('/chat', [ChatController::class,'index'])->name('refer.chat');
Route::get('/group-chat', [ChatController::class,'group_chat']);
Route::post('/getGroupChatusers', [ChatController::class,'getGroupChatusers'])->name('getGroupChatusers');
Route::post('/search_user',[ChatController::class,'search_user'])->name('search_user');
Route::post('/showchat',[ChatController::class,'showchat'])->name('showchat');
Route::post('/ShowGroupChat',[ChatController::class,'ShowGroupChat'])->name('ShowGroupChat');
Route::post('/getReplyUser',[ChatController::class,'getReplyUser'])->name('getReplyUser');
Route::post('/getGroupReplyUser',[ChatController::class,'getGroupReplyUser'])->name('getGroupReplyUser');
Route::post('/getChatusers',[ChatController::class,'getChatusers'])->name('getChatusers');
Route::post('/msg_send_write_msg',[ChatController::class,'msg_send_write_msg'])->name('msg_send_write_msg');
Route::post('/submitGroupChat',[ChatController::class,'submitGroupChat'])->name('send-group-chat');
Route::post('/DeleteChat',[ChatController::class,'DeleteChat'])->name('DeleteChat');
Route::post('/DeleteGroupChat',[ChatController::class,'DeleteGroupChat'])->name('DeleteGroupChat');
// chat
//user-sale
Route::post('/get/user/id', [HomeController::class,'getUserId'])->name('get.user.id');
Route::post('/get/product/price', [HomeController::class,'getProductPrice'])->name('get.product.price');
Route::post('/sale/product', [HomeController::class,'saleProduct'])->name('sale.product');
Route::get('/sale',[HomeController::class,'sale_log'])->name('sale.history');

// kyc
   Route::get('/kyc', [HomeController::class, 'kyc']);
   Route::post('/update-kyc', [HomeController::class, 'update_kyc'])->name('update.kyc');
   Route::post('store/bank/kyc', [HomeController::class, 'updateBankKyc'])->name('submit.bank.kyc');
   Route::get('/bank-kyc', [HomeController::class, 'bank_kyc']);
   
// kyc



  // End chat route
 Route::get('/profile', [HomeController::class, 'update_profile'])->name('user.profile-setting');
 Route::post('/profile/update', [HomeController::class, 'update_profile_setting'])->name('profile.update');
 Route::get('/my-referrals', [HomeController::class, 'my_referrals'])->name('my.referrals');
   Route::get('/my_level_team', [HomeController::class, 'my_level_team'])->name('my_level_team');

  Route::get('/my-global-team', [HomeController::class, 'my_global_team'])->name('my.global.team');
 Route::get('/my-binary-tree', [HomeController::class, 'my_binary_team'])->name('my.binary.team');
 Route::get('/my-binary-tree/{username}', [HomeController::class, 'my_binary_team'])->name('my.binary.team');
 Route::post('/get-binary-tree', [HomeController::class, 'get_binary_team'])->name('get.binary.team');

 Route::get('/my-tree', [HomeController::class, 'my_team'])->name('my.team'); 
 Route::get('/my-tree/{username}', [HomeController::class, 'my_team'])->name('my.team');
 Route::post('/get-my-tree', [HomeController::class, 'get_my_team']);
  
  Route::get('/autopool_li', [HomeController::class, 'autopool_position']);


 Route::get('/tree-view', [HomeController::class, 'tree_view']);
 Route::get('/tree-view/{package_id}', [HomeController::class, 'tree_view']);
 Route::get('/board-tree-view/{package_id}/{team_id}', [HomeController::class, 'board_tree_view']);

 Route::get('/withdraw-request', [HomeController::class, 'withdraw'])->name('withdraw');  
 Route::get('/withdraw-log', [HomeController::class, 'withdrawHistory'])->name('withdraw.history');
 Route::post('/withdraw/preview', [HomeController::class, 'withdrawPreview'])->name('withdraw.preview.user');
 Route::post('/confirm/withdraw', [HomeController::class, 'storeWithdraw'])->name('confirm.withdraw.store');
 Route::post('/cancel/withdraw', [HomeController::class, 'withdrawCancelled'])->name('withdraw.cancelled');
 
 /* route create 27/05/2023 */
 




 



 Route::get('/change-password', [HomeController::class, 'change_password'])->name('change.password');
   Route::get('/update-password', [HomeController::class, 'change_password']);
 Route::post('/update-passwords', [HomeController::class, 'updatepassword']);
 Route::get('/deposit', [HomeController::class,'depositIndex'])->name('deposit');
 Route::get('/ajax-pending-deposits', [HomeController::class,'ajax_pending_deposits']);
 Route::post('/deposit/fund', [HomeController::class, 'depositFund'])->name('deposit.fund');
  
  
Route::post('deposit_action_transaction', [HomeController::class, 'deposit_action_transaction'])->name('deposit_action_transaction');
  
  // Package Check //

 //
 Route::get('/minting-package', [HomeController::class, 'packageList'])->name('my.packages');

  Route::get('/claim', [HomeController::class, 'claim'])->name('claim');
 
 
  Route::get('/lend/preview',  [HomeController::class, 'lendPreview'])->name('lend.preview');
 Route::get('/pack/{slug}', [HomeController::class, 'package_details'])->name('pack.preview');
 
 Route::post('/pack/confirm', [HomeController::class, 'package_confirm'])->name('confirm.pack.buy');


 Route::get('pay/resp/{payment_id}', [HomeController::class, 'payment_status'])->name('pay.resp');
 //Route::get('minting-log', [HomeController::class, 'minting_log'])->name('minting.log');
 
 Route::get('/support', [TicketController::class,'ticketIndex'])->name('support');
 Route::get('/support/new', [TicketController::class,'ticketCreate'])->name('add.new.ticket');
 Route::post('/store/ticket', [TicketController::class,'ticketStore'])->name('ticket.store');
 Route::get('/comment/close/{ticket}', [TicketController::class,'ticketClose'])->name('ticket.close');
 Route::get('/support/reply/{ticket}', [TicketController::class,'ticketReply'])->name('ticket.customer.reply');
 Route::post('/support/store/{ticket}', [TicketController::class,'ticketReplyStore'])->name('store.customer.reply');

 Route::get('/transactions', [HomeController::class, 'all_transactions'])->name('trans');
 Route::get('/ajax-transactions', [HomeController::class, 'ajax_all_transactions']);
 Route::get('/referral-income', [HomeController::class, 'referral_income'])->name('referral.income');
 Route::get('/ajax-referral-income', [HomeController::class, 'ajax_referral_income']);

 Route::get('/royalty_income', [HomeController::class, 'royalty_income'])->name('royalty_income');
 Route::get('/ajax_royalty_income', [HomeController::class, 'ajax_royalty_income']);


 Route::get('/globalpool-report', [HomeController::class, 'roi_report'])->name('roi.report');
 Route::get('/ajax-roi-report', [HomeController::class, 'ajax_roi_report']);

 Route::get('/roi-report', [HomeController::class, 'roi_report_original'])->name('roi_report_original');
 Route::get('/ajax-roi-report-original', [HomeController::class, 'ajax_roi_report_original']);




 Route::get('/level-income', [HomeController::class, 'level_income'])->name('level.income');
 Route::get('/ajax-level-income', [HomeController::class, 'ajax_level_income']);

 
 Route::get('/reward-report', [HomeController::class, 'reward_income'])->name('reward.income');
 Route::get('/ajax-reward-report', [HomeController::class, 'ajax_reward_income']);
 
// Mile stone route start

 Route::get('/mile_stone', [HomeController::class, 'mile_stone'])->name('mile_stone');
 Route::get('/ajax-mile_stone', [HomeController::class, 'ajax_mile_stone']);

// Daily _passive start

 Route::get('/daily_passive', [HomeController::class, 'daily_passive'])->name('daily_passive');
 Route::get('/ajax-daily_passive', [HomeController::class, 'ajax_daily_passive']);




Route::get('/binary-income', [HomeController::class, 'binary_income_report']);   
Route::get('/ajax-binary-income-report', [HomeController::class, 'ajax_binary_income_report']);

//
Route::get('/pairing-bonus', [HomeController::class, 'pairing_bonus_report']);   
Route::get('/ajax-pairing-bonus-report', [HomeController::class, 'ajax_pairing_bonus_report']);


Route::get('/matching-bonus', [HomeController::class, 'matching_bonus_report']);   
Route::get('/ajax-matching-bonus-report', [HomeController::class, 'ajax_matching_bonus_report']);

Route::get('/mastership-bonus', [HomeController::class, 'mastership_bonus_report']);   
Route::get('/ajax-mastership-bonus-report', [HomeController::class, 'ajax_mastership_bonus_report']); 

//

Route::get('/autopool-report', [HomeController::class, 'autopool_income_report']);
Route::get('/ajax-autopool-income-report', [HomeController::class, 'ajax_autopool_income_report']);

Route::post('/validate/auth', [HomeController::class, 'approvePendingRequest'])->name('validate.auth');

Route::get('spin-reward', [HomeController::class, 'spinReward']);
Route::post('spin/winning', [HomeController::class, 'updateSpinWinning'])->name('update.spin.winning');






Route::get('transaction-pins',[UserPinController::class,'transactionPin']);
Route::get('transferred-pin',[UserPinController::class,'transferredPin']);
Route::get('request-pin',[UserPinController::class,'requestPin']);
Route::get('my-used-pin',[UserPinController::class,'myUsedPin']);
Route::get('my-unused-pin',[UserPinController::class,'myUnusedPin']);
Route::post('user/pin/transfer',[UserPinController::class,'userPinTransfer'])->name('user.pin.transfer');
Route::post('verify/user/pin/transfer',[UserPinController::class,'verifyUserPinTransfer'])->name('verify.user.pin.transfer');
Route::post('user/pin/request/submit',[UserPinController::class,'userPinRequestSubmit'])->name('user.submit.pin.request');
Route::post('user/pin/request/delete',[UserPinController::class,'userPinRequestDelete'])->name('user.pin.request.delete');


Route::post('/get/ajax/user', [UserPinController::class, 'confirmUserAjax'])->name('get.ajax_user');

Route::get('request-product-pin',[UserPinController::class,'requestProductPin']);
Route::get('transaction-product-pins',[UserPinController::class,'transactionProductPin']);
Route::get('transferred-product-pin',[UserPinController::class,'transferredProductPin']);

Route::get('my-used-product-pin',[UserPinController::class,'myUsedProductPin']);
Route::get('my-unused-product-pin',[UserPinController::class,'myUnusedProductPin']);

Route::post('pin/product/request/save',[UserPinController::class,'productPinRequestSubmit'])->name('user.submit.pin.product.request');
Route::post('product/pin/transfer',[UserPinController::class,'productPinTransfer'])->name('product.pin.transfer');




Route::post('check-unused-pin', [HomeController::class, 'check_unused_pin'])->name('get.unused.pin');
Route::post('check/unused/pin', [HomeController::class, 'check_unusedcash_pin'])->name('check.unused.pin');
 
Route::get('rewards', [HomeController::class, 'my_rewards']);
Route::get('recharge-wallet', [HomeController::class, 'rechargeWallet']);
Route::post('topup/cash/wallet', [HomeController::class,'topupCashWallet'])->name('topup.cash.wallet');
Route::get('activate-account', [HomeController::class, 'ActivateAccount']);

Route::post('/activate/validate', [HomeController::class,'activate_account_validate'])->name('activate.account');

//recharge-wallet
  
// add User
   Route::get('/add-user', [HomeController::class, 'add_user']);
  Route::post('/get/user/ref/id', [HomeController::class,'getUserRefId'])->name('get.user.ref.id');
 Route::post('/get/user/pos', [HomeController::class,'getUserPosition'])->name('get.newuser.position');

 Route::post('/create/new/account', [HomeController::class,'createNewAccount'])->name('create.new.account');

  Route::get('/reg-success', [HomeController::class, 'reg_success']);


Route::get('left-team-sales', [HomeController::class, 'leftTeamSales']);
Route::get('right-team-sales', [HomeController::class, 'rightTeamSales']);


Route::post('user-payment-info', [HomeController::class, 'getUserPaymentInfo'])->name('get.user.payment.info');
Route::post('user-pay-form', [HomeController::class, 'getUserPaymentForm'])->name('get.user.payment.form');
Route::post('upload/payement/reciept', [HomeController::class, 'uploadPaymentReciept'])->name('upload.payment.reciept');


Route::post('receipt-info', [HomeController::class, 'getReceiptInfo'])->name('get.receipt.info');
Route::post('update/receipt/status', [HomeController::class, 'updateReceiptStatus'])->name('update.receipt.status');








/*****************Service Portal*************************/

Route::get('add-service', [ServiceController::class, 'addNewService']);
Route::get('edit-service/{id}', [ServiceController::class, 'editService']);
Route::get('my-services', [ServiceController::class, 'myServices']);
Route::post('get/sub/cates', [ServiceController::class, 'getSubCates'])->name('get.sub.cates');
Route::post('submit/service/data', [ServiceController::class, 'submitService'])->name('submit.service.data');
Route::post('update/service/data', [ServiceController::class, 'updateService'])->name('update.service.data');
Route::post('del/pack/gall', [ServiceController::class, 'del_pack_gallary'])->name('del.pack.gall');


/*****************Service Portal*************************/




#order
Route::get('recruitment/orders', [SiteController::class, 'pack_orders'])->name('pack.orders');
Route::get('recorder/{order_number}', [SiteController::class,'reorderDetails'])->name('user.reorder');
Route::get('order/', [SiteController::class,'order'])->name('order');
Route::get('order/{order_number}', [SiteController::class,'orderDetails'])->name('user.order');
Route::get('print/{order}', [SiteController::class,'printInvoice'])->name('print.invoice');
Route::get('/check_transaction_pin', [HomeController::class, 'check_transaction_pin'])->name('check_transaction_pin');




 Route::get('/rankand_reward', [HomeController::class, 'rankand_reward'])->name('rankand_reward');
 
 Route::get('my_pool_team', [HomeController::class, 'my_pool_team'])->name('my_pool_team');

Route::post('/get_user_address_for_level_income', [HomeController::class, 'getEligibleUserAddressForLevelIncome'])->name('get_user_address_for_level_income');



});
// Route::post('forget-password', [TwilioSMSController::class, 'forget_password'])->name('password.forget');
Route::post('forget-password', [TwilioSMSController::class, 'forget_password'])->name('user.password.request');
Route::post('update-password', [TwilioSMSController::class, 'update_passwords'])->name('update.passwords');
Route::get('forget-password/{id}/{token}', [TwilioSMSController::class, 'forget_password_page']);

Route::get('welcome-letter',[HomeController::class,'downloadPDF']);

Route::post('send/enquiry',[FrontController::class,'submit_enquiry'])->name('send.enquiry');

Route::get('quick-view/', [SiteController::class,'quickView'])->name('quick-view');


#guest
Route::get('guestcart/', [GuestController::class,'guestShoppingCart'])->name('guest.shopping-cart');
Route::get('guestcheckout/', [GuestController::class,'guestcheckout'])->name('guest.checkout');
Route::post('/Guestcheckout/{type}', [OrderController::class,'GuestconfirmOrder'])->name('Guest.checkout-to-payment');




//Auth::routes(['register' => false]);
Route::get('/registerq', function() {
    return redirect('/login');
});


// Route::get('article/detail/{id}', [SiteController::class,'articleDetails'])->name('article.detail');
Route::get('article/detail', [SiteController::class,'articleDetails'])->name('article.detail');
Route::get('legal', [SiteController::class,'legal'])->name('legal'); 
Route::get('gallery', [SiteController::class,'gallery'])->name('gallery'); 
Route::get('/investment_index', [HomeController::class, 'investment_index'])->name('investment_index');

Route::get('/investment_pack', [HomeController::class, 'investment_package_details'])->name('investment_package_details');

Route::post('investment_package_confirm', [HomeController::class, 'investment_package_confirm'])->name('investment_package_confirm');
Route::get('investment_pack_orders', [SiteController::class, 'investment_pack_orders'])->name('investment_pack_orders');


Route::get('transferPage', [HomeController::class, 'transferPage'])->name('transferPage');
Route::post('/transfer/fund', [HomeController::class, 'transferFund'])->name('transfer.confirm');
Route::get('/p2p-transfer-log', [HomeController::class, 'p2pTransferLog']);
Route::get('/ajax-p2p-transfer-log', [HomeController::class, 'ajaxP2PTransferLog']);
Route::post('/get_user_id_for_fund_transfer', [HomeController::class,'get_user_id_for_fund_transfer'])->name('get_user_id_for_fund_transfer');
Route::get('wallettransferPage', [HomeController::class, 'wallettransferPage'])->name('wallettransferPage');
// Earning to withdrawl
Route::get('earningtoWithdral', [HomeController::class, 'wallettransferPage'])->name('earningtoWithdral');
Route::get('withdrawltoRegistration', [HomeController::class, 'wallettransferPage'])->name('withdrawltoRegistration');


Route::post('wallet_transfer_confirm', [HomeController::class, 'wallet_transfer_confirm'])->name('wallet_transfer_confirm');
Route::get('/ajax-wallet-transfer-log/{type}', [HomeController::class, 'ajaxwalletTransferLog']);
Route::post('wallet_transfer_confirm_w2r', [HomeController::class, 'wallet_transfer_confirm_w2r'])->name('wallet_transfer_confirm_w2r');
Route::get('allowance', [HomeController::class, 'allowance'])->name('allowance');
Route::post('allowance_action', [HomeController::class, 'allowance_action'])->name('allowance_action');



Route::view('terms','manage/front/terms-and-conditions')->name('terms');

Route::view('privacy','manage/front/privacy')->name('privacy');

Route::get('/test-team', function(){
  dd(getTeamChilds(2));
});


Route::get('/test-team2', function(){
  dd(getUnilevelUpline(206));
});