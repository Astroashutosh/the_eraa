<?php 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\GeneralController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BlockChainController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\EmailController;
use App\Http\Controllers\Admin\PinController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\Package\PackageController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CronController;
/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/
/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/


Route::prefix('admin')->group(function(){
   Route::get('get_csrf', [BlockChainController::class,'get_csrf'])->name('get_csrf');
 Route::middleware(['auth', 'user-access:admin'])->group(function () {

  //rank.
  Route::get('/test-rank',[CronController::class,'rank_archived']);
  Route::get('/test-bonus-rank',[CronController::class,'bonus_rank_archived']);
  Route::get('/test-gap',[CronController::class,'testgapcomm']);
  Route::get('/totalper',[CronController::class,'totalper']);

   
   
  Route::get('/home', [AdminController::class, 'dashboard_page'])->name('admin.home'); 
   
   Route::get('/turnover',[AdminController::class,'company_turnover']);
   Route::get('/turnover-report',[AdminController::class,'company_turnover_report']);
   
  Route::get('/income-testing', [AdminController::class, 'income_testing'])->name('level.testing');
  Route::post('/admin/pan/status', [AdminController::class, 'pan_update_user_status'])->name('admin.pan.status');
  Route::get('/level-wise-testing', [AdminController::class, 'level_wise_testing'])->name('level.wise.testing');
  Route::get('/level-wise-users/{id}', [AdminController::class, 'level_wise_users'])->name('level.users');
  Route::post('/view_users', [AdminController::class, 'view_users'])->name('view_users');
  Route::post('/view_earning', [AdminController::class, 'view_earning'])->name('view_earning');
  Route::get('/cron-jobs', [AdminController::class, 'cron_jobs'])->name('cron.jobs');
  Route::post('/run/jobs', [AdminController::class, 'run_jobs'])->name('admin.run.jobs');
  Route::post('/delete', [AdminController::class, 'delete_record'])->name('admin.delete');
  Route::post('/admin/user/status', [AdminController::class, 'update_user_status'])->name('admin.user.status');
  Route::post('/admin/user/ublockstatus', [AdminController::class, 'update_user_ublockstatus'])->name('admin.user.ublockstatus');
  Route::post('/admin/resend/veremail', [AdminController::class, 'resend_veremail'])->name('admin.resend.veremail');
  Route::get('/email-template', [GeneralController::class, 'email_template'])->name('email.template');
  Route::get('/privacy-policy-setting', [GeneralController::class, 'privacy_policy_setting'])->name('privacy.setting');
  Route::get('/general-settings', [GeneralController::class, 'general_setting'])->name('general.settings');
  Route::get('/smtp-setting', [GeneralController::class, 'smtp_setting'])->name('smtp.setting');
  Route::get('/welcome-template', [GeneralController::class, 'welcome_template'])->name('welcome.template');
  Route::put('/update/welcome_template/{id}', [GeneralController::class, 'update_welcome_template'])->name('update.welcome.template');
  Route::put('/update/template/{id}', [GeneralController::class, 'updateTemplate'])->name('update.template');
  Route::put('/update/privacy_policy/{id}', [GeneralController::class, 'updateprivacy_policy'])->name('update.privacy_policy');
  Route::get('/gateway-setting', [GeneralController::class, 'gateway_setting'])->name('gateway.setting');
  Route::get('/level-commission', [GeneralController::class, 'level_commission'])->name('level.commission');
    Route::get('/pair-bonus-setting', [GeneralController::class, 'pair_bonus_setting'])->name('pair.bonus.setting');
    Route::put('/update/pair/bonus/{id}', [GeneralController::class, 'update_pair_bonus_setting'])->name('update.pair.bonus');
    Route::put('/update/pair/pvs/{id}', [GeneralController::class, 'update_pair_pvs_setting'])->name('update.pair.pvs');
  Route::get('/charge-setting', [GeneralController::class, 'charge_setting']);
  Route::get('/reward-setting', [GeneralController::class, 'reward_setting']);
  Route::get('/reward-update/{id}', [GeneralController::class, 'reward_update']);
  Route::put('/update/reward/{id}', [GeneralController::class, 'updateReward'])->name('update.reward');
  Route::get('/rank-setting', [GeneralController::class, 'rank_setting']);
  
  Route::get('/rank-update/{id}', [GeneralController::class, 'rank_update']);
  Route::post('/del/rank/level', [GeneralController::class, 'delete_rank_level'])->name('del.rank.level');
   
   
     Route::get('/game_setting', [GeneralController::class, 'game_setting'])->name('game_setting');
  Route::put('/update_game_setting/{id}', [GeneralController::class, 'update_game_setting'])->name('update_game_setting');

   
     Route::post('/update_game_profit_margin', [GeneralController::class, 'update_game_profit_margin'])->name('update_game_profit_margin');
   
      Route::get('/rewards_setting', [GeneralController::class, 'rewards_setting'])->name('rewards_setting');
  Route::put('/update_rewards_setting/{id}', [GeneralController::class, 'update_rewards_setting'])->name('update_rewards_setting');
   

// questions and answer route start






Route::post('/qna-form', [GeneralController::class, 'Update_question'])->name('qna.store');





// questions and answer route end



  Route::put('/update/rank/{id}', [GeneralController::class, 'updateRank'])->name('update.rank');
  Route::put('/update/commission/{id}', [GeneralController::class, 'updateCommission'])->name('update.commission');
  Route::put('/update/gateway/{id}', [GeneralController::class, 'updateGateway'])->name('update.gateway');
  Route::post('/charge/update', [GeneralController::class, 'update_charge_setting'])->name('charge.update');
  Route::post('/token/update', [GeneralController::class, 'update_token_value'])->name('update.token.value');
  Route::post('/general/update', [GeneralController::class, 'update_general_setting'])->name('general.update');
  Route::post('/smtp/update', [GeneralController::class, 'update_smtp_setting'])->name('smtp.update'); 
  Route::post('/send/test/email', [GeneralController::class, 'testEmailSend'])->name('send.test.email');
  Route::get('/add-package', [PackageController::class, 'add_package'])->name('add.package');
  Route::get('/edit-package/{id}', [PackageController::class, 'add_package']);
  Route::post('/package/submit', [PackageController::class, 'save'])->name('package.save');
  Route::post('/package/feature/delete', [PackageController::class, 'del_pack_feature'])->name('del.pack.feature');
  Route::post('/package/level/delete', [PackageController::class, 'del_pack_level'])->name('del.pack.level');
  Route::get('/minting/packages', [PackageController::class, 'package_list'])->name('package.list');
  Route::get('/minting-investment', [PackageController::class, 'package_purchase_list'])->name('package.purchase');
  Route::get('/get-activations', [PackageController::class, 'get_activations']);
  Route::get('/one-per-packages', [PackageController::class, 'one_pre_package_users'])->name('one.per.packages.user.list');
  Route::get('/self-packages', [PackageController::class, 'self_package_purchase_list'])->name('seft.package');
  Route::get('/assigned-packages', [PackageController::class, 'admin_assigne_package_purchase_list'])->name('assigned.package');
  Route::get('/members', [AdminController::class, 'registered_users'])->name('registered.users');
  Route::get('/get-members', [AdminController::class, 'ajax_registered_users']);
  Route::get('/export-active-users-excel', [AdminController::class, 'activeUserExportExcel']);
  Route::get('/export-active-users-csv', [AdminController::class, 'activeUserExportCSV']);
  Route::get('/export-inactive-users-excel', [AdminController::class, 'inactiveUserExportExcel']);
  Route::get('/export-inactive-users-csv', [AdminController::class, 'inactiveUserExportCSV']);
  Route::get('/export-ban-users-excel', [AdminController::class, 'banUserExportExcel']);
  Route::get('/export-ban-users-csv', [AdminController::class, 'banUserExportCSV']);
  Route::get('/user/pdf', [AdminController::class, 'createUserPDF'])->name('user.pdf');
  Route::get('/profile', [AdminController::class, 'profile']);
  Route::get('/profile/{id}', [AdminController::class, 'profile'])->name('user.profile');
  Route::get('/update-profile', [AdminController::class, 'update_profile']);
  Route::get('/update-profile/{id}', [AdminController::class, 'update_profile'])->name('user.update_profile');
  Route::post('/profile/sendsms', [AdminController::class, 'profile_send_sms'])->name('admin.profile.sendsms');
  Route::get('/user/tree/{username}', [AdminController::class, 'user_tree'])->name('user.tree');
  Route::get('/user/binary_tree/{username}', [AdminController::class, 'user_binary_tree'])->name('user.binary.tree');
  Route::post('/user/binary/tree', [AdminController::class, 'getUserBinaryTree'])->name('get.user.binary.tree');
  Route::post('/profile/update', [AdminController::class, 'profile_update'])->name('admin.profile.update');
  Route::post('/package/upgrade', [AdminController::class, 'package_upgrade'])->name('admin.package.upgrade'); 
  Route::put('/pass/update/{id}', [AdminController::class, 'update_userpass'])->name('update.user.pass');
  Route::get('/ban-members', [AdminController::class, 'ban_users'])->name('ban.users');
  Route::get('/inactive-members', [AdminController::class, 'inactive_users'])->name('inactive.users');
  Route::get('/get-inactive-members', [AdminController::class, 'get_inactive_users']);
  Route::get('/transactions', [AdminController::class, 'admin_all_transactions']);
  Route::get('/ajax-transactions', [AdminController::class, 'ajax_admin_all_transactions']);
  Route::get('/referral-commission', [AdminController::class, 'admin_referral_bonus']);    
  Route::get('/ajax-referral-commission', [AdminController::class, 'ajax_admin_referral_commission']);  
  
  
 Route::get('/leadership_reward', [AdminController::class, 'leadership_reward'])->name('leadership_reward');
Route::get('/investment_report', [AdminController::class, 'investment_report'])->name('investment_report');
  
  
  // Route mile stone 

  Route::get('/mile_stone', [AdminController::class, 'mile_stone']);    
  Route::get('/ajax-mile_stone', [AdminController::class, 'ajax_mile_stone']); 

// daily passive route

  Route::get('/daily_passive', [AdminController::class, 'daily_passive']);    
  Route::get('/ajax-daily_passive', [AdminController::class, 'ajax_daily_passive']); 

  
  
  
  
  
  Route::get('/total_lapse', [AdminController::class, 'total_lapse'])->name('total_lapse');   

  Route::get('/ajax_total_lapse', [AdminController::class, 'ajax_total_lapse'])->name('ajax_total_lapse');
  
  
  Route::get('/binary-bonus', [AdminController::class, 'binary_bonus']);   
  Route::get('/ajax-binary-bonus', [AdminController::class, 'ajax_binary_bonus']);  
  Route::get('/global-circle-bonus', [AdminController::class, 'global_circle_bonus']);   
  Route::get('/ajax-global-circle-bonus', [AdminController::class, 'ajax_global_circle_bonus']);
  Route::get('/lucky-draw-report', [AdminController::class, 'lucky_draw_report']);   
  Route::get('/ajax-lucky-draw-report', [AdminController::class, 'ajax_lucky_draw_report']);  
  Route::get('/pool-bonus-report', [AdminController::class, 'pool_bonus_report']);   
  Route::get('/ajax-pool-bonus-report', [AdminController::class, 'ajax_pool_bonus_report']); 
  Route::get('/reward-report', [AdminController::class, 'reward_report']);   
  Route::get('/ajax-reward-report', [AdminController::class, 'ajax_reward_report']); 
  Route::get('/crowd-bonus-report', [AdminController::class, 'crowd_bonus_report']);   
  Route::get('/ajax-crowd-bonus-report', [AdminController::class, 'ajax_crowd_bonus_report']);
  Route::get('/wallet-transfer-report', [AdminController::class, 'wallet_transfer_report']);   
  Route::get('/ajax-wallet-transfer-report', [AdminController::class, 'ajax_wallet_transfer_report']);  
  Route::get('/luckydraw-wallet-transfer-report', [AdminController::class, 'luckydraw_wallet_transfer_report']);   
  Route::get('/ajax-luckydraw-wallet-transfer-report', [AdminController::class, 'ajax_luckydraw_wallet_transfer_report']);  
  Route::get('/roi-bonus', [AdminController::class, 'admin_roi_report']); 
   
   Route::get('/globalpool-income', [AdminController::class, 'admin_globalpool_income']);   
    Route::get('/ajax-globalpool-income', [AdminController::class, 'ajax_admin_globalpool_income']);  
   
  Route::get('/ajax-roi-bonus', [AdminController::class, 'ajax_admin_roi_report']);   
  Route::get('/direct-highest-members', [AdminController::class, 'direct_highest_members']);
  Route::get('/export-top-leaders-excel', [AdminController::class, 'TopLeadersExportExcel']);
  Route::get('/export-top-leaders-csv', [AdminController::class, 'TopLeadersExportCSV']);
  Route::get('/referral-income', [AdminController::class, 'admin_referral_bonus']); 
  Route::get('/level-income', [AdminController::class, 'admin_level_income']);
  Route::get('/ajax-level-income', [AdminController::class, 'ajax_admin_level_income']);
  Route::get('/coin-payments', [AdminController::class, 'admin_coin_payments']);
  Route::get('/ajax-coin-payments', [AdminController::class, 'ajax_admin_coin_payments']);
  Route::get('/coin-payments', [AdminController::class, 'admin_coin_payments']);
  Route::get('/ajax-coin-payments', [AdminController::class, 'ajax_admin_coin_payments']);
  Route::get('/daily-business-report', [AdminController::class, 'daily_business_report']);
  Route::post('/ajax-daily-business-report', [AdminController::class, 'ajax_daily_business_report']);
  Route::get('/country-business-report', [AdminController::class, 'country_business_report']);
  Route::get('/ajax-country-business-report', [AdminController::class, 'ajax_country_business_report']);
  Route::get('/roi-report', [AdminController::class, 'admin_roi_report']);

  Route::get('/autopool-report', [AdminController::class, 'admin_autopool_report']);
  Route::get('/ajax-autopool-bonus', [AdminController::class, 'ajax_admin_autopool_report']);

  //
  Route::get('/pairing-bonus-report', [AdminController::class, 'admin_pairing_bonus_report']);
  Route::get('/ajax-pairing-bonus-bonus', [AdminController::class, 'ajax_admin_pairing_bonus_report']);


  Route::get('/mastership-bonus-report', [AdminController::class, 'admin_mastership_bonus_report']);
  Route::get('/ajax-mastership-bonus-bonus', [AdminController::class, 'ajax_admin_mastership_bonus_report']);

  Route::get('/mataching-bonus-report', [AdminController::class, 'admin_mataching_bonus_report']);
  Route::get('/ajax-mataching-bonus-bonus', [AdminController::class, 'ajax_admin_mataching_bonus_report']);

  //
  Route::get('/token-report', [AdminController::class, 'admin_token_report']);
  Route::get('/rank-reward', [AdminController::class, 'admin_rank_reward']);
  Route::get('/ajax-rank-reward', [AdminController::class, 'ajax_admin_rank_reward']);
  Route::get('/withdraw/requests', [AdminController::class, 'requestWithdraw']);
  Route::get('/ajax/withdraw/requests', [AdminController::class, 'ajax_requestWithdraw']); 
  Route::get('/withdraw/history', [AdminController::class, 'withdraw_history']);
  Route::get('/faq/category', [AdminController::class, 'faq_category']);
  Route::post('/update-faq-ctg', [AdminController::class, 'update_faq_ctg']);
  Route::post('/add_faq_ctg', [AdminController::class, 'add_faq_ctg']);
  Route::get('/withdraw/log', [AdminController::class, 'showWithdrawLog'])->name('withdraw.viewlog.admin');
  Route::get('/withdraw/details/{id}', [AdminController::class, 'detailWithdraw'])->name('withdraw.detail.user');
  Route::get('/exchange/requests', [AdminController::class, 'exchangeRequest'])->name('exchange.request.admin'); 
  Route::get('/exchange/log', [AdminController::class, 'exchangeLog'])->name('exchange.log.admin');
  Route::get('/change-password', [AdminController::class, 'change_password'])->name('change.password');
  Route::post('/update-password', [AdminController::class, 'updatepassword'])->name('update.password');
  Route::post('/withdraw/update/{id}', [AdminController::class, 'repondWithdraw'])->name('withdraw.process');
  Route::get('/deposit-log', [AdminController::class, 'depositLog'])->name('deposit.log');
  Route::get('/ajax-pending-deposits', [AdminController::class, 'ajaxPendingDeposit']);
  Route::get('/pending-missing-package', [AdminController::class, 'missing_package']);
  Route::get('/get-missing-package', [AdminController::class, 'get_missing_package']);
  Route::get('/missing-package', [AdminController::class, 'search_missing_package']);
  Route::get('/approved-missing-package', [AdminController::class, 'approved_missing_package']);
  Route::post('/approve-package-request', [AdminController::class, 'approve_package_request']);
  Route::get('/supports/{status}', [TicketController::class,'indexSupport'])->name('support.admin.index');
  Route::get('/support/reply/{ticket}', [TicketController::class,'adminSupport'])->name('ticket.admin.reply');
  Route::post('/reply/{ticket}', [TicketController::class,'adminReply'])->name('store.admin.reply');
  Route::get('/support/close/{id}', [TicketController::class,'ticketCloseadmin'])->name('ticket.admin.close');
  //make franchise
  Route::get('/user/franchise/{id}', [AdminController::class, 'user_franchise'])->name('user.franchise');
  Route::post('/franchise/submit', [AdminController::class, 'save'])->name('franchise.save');
  Route::get('/franchise-list', [AdminController::class, 'franchise_list']);
  Route::get('/user/franchise-wallet/{id}', [AdminController::class, 'user_franchise_wallet'])->name('user.franchise.wallet');
  Route::post('/franchise-wallet/submit', [AdminController::class, 'franchise_wallet_save'])->name('franchise.wallet.save');
  Route::get('/franchise-wallet-list', [AdminController::class, 'franchise_wallet_list']); 
      #vikas
  Route::post('/reply', [TicketController::class,'adminReplynew'])->name('admin.reply');
      // Route::get('/PackagePassword', [GeneralController::class, 'PackagePassword'])->name('package.password');
  Route::post('package/pass/update', [GeneralController::class, 'update_package_pass'])->name('update.package.pass');
//CMS ROUTES
  //Route::get('/contact-us', [GeneralController::class, 'contact_us'])->name('contact.us');
  Route::put('/update/contact_us/{id}', [GeneralController::class, 'updatecontact_us'])->name('update.contact_us');
  Route::get('/social-link', [GeneralController::class, 'social_link'])->name('social.link');
  Route::put('/update/social_link/{id}', [GeneralController::class, 'updatesocial_link'])->name('update.social_link');
  Route::get('/footer-content', [GeneralController::class, 'footer_content'])->name('footer.content');
  Route::put('/update/footer_content/{id}', [GeneralController::class, 'updatefooter_content'])->name('update.footer.content');  
  Route::get('/tech-policy', [GeneralController::class, 'tech_policy'])->name('tech.policy');
  Route::put('/update/tech_policy/{id}', [GeneralController::class, 'updatetech_policy'])->name('update.tech_policy');
  Route::get('/ad-aggrement', [GeneralController::class, 'ad_aggrement'])->name('ad.aggrement');
  Route::put('/update/ad-aggrement/{id}', [GeneralController::class, 'updatead_aggrement'])->name('update.ad_aggrement');
  Route::get('/use-policy', [GeneralController::class, 'use_policy'])->name('use.policy');
  Route::put('/update/use-policy/{id}', [GeneralController::class, 'updateuse_policy'])->name('update.use_policy');
        // restaking
  Route::get('/restaking', [RestakingController::class, 'index'])->name('restaking');
  Route::get('/add-restaking', [RestakingController::class, 'add_restaking'])->name('add.restaking');
  Route::get('/add-restaking/{id}', [RestakingController::class, 'add_restaking'])->name('edit.restaking');
  Route::post('/submit-restaking', [RestakingController::class, 'submit_restaking'])->name('submit.restaking');
  Route::get('/restaking-investment', [RestakingController::class, 'restaking_investment']);
  Route::get('/send-restaking-token', [RestakingController::class, 'send_restaking_token']);
  Route::get('/restaking-reward', [RestakingController::class, 'restaking_reward']);
       // restaking

      
    // token value setting
  Route::get('/token-settings', [GeneralController::class, 'token_setting']);
    // token value setting

      // terms & conditions
  Route::get('/terms-and-conditions', [GeneralController::class, 'terms_and_conditions']);
  Route::put('/update/terms/{id}', [GeneralController::class, 'update_terms'])->name('update.terms');
      // terms & conditions
  Route::get('/token-transfer-report', [AdminController::class, 'token_transfer_report']);
  Route::get('/ajax-token-transfer-report', [AdminController::class, 'ajax_token_transfer_report']);
  Route::get('/usdt-transfer', [AdminController::class, 'usdt_transfer']);
  Route::get('/ajax-usdt-transfer-log', [AdminController::class, 'ajaxUsdtTransferLog']);
  Route::post('/send/reward', [AdminController::class, 'send_reward'])->name('admin.send.reward');
// luckydraw routes
  Route::get('/luckydraw-participates', [AdminController::class, 'luckydrawParticipates']);
  Route::get('/ajax-lucky-draw-participates', [AdminController::class, 'ajaxLuckydrawParticipates']);
  Route::get('/luckydraw-log', [AdminController::class, 'luckydrawLog']);
  Route::get('/ajax-luckydraw-log', [AdminController::class, 'ajax_luckydraw_Log']);
  // kyc request
  Route::get('/kyc/requests', [AdminController::class, 'kyc_request']);
  Route::get('/kyc/requests/log', [AdminController::class, 'kyc_request_log']);
  Route::post('/kyc/requests/reject', [AdminController::class, 'kyc_request_reject'])->name('kyc.request.reject');
  Route::post('/kyc/requests/accept', [AdminController::class, 'kyc_request_accept'])->name('kyc.request.accept');

  #store
  Route::get('/categories', [AdminController::class, 'categories']);
  Route::get('/add-category', [AdminController::class, 'add_category'])->name('add.category');
  Route::get('/edit-category/{id}', [AdminController::class, 'add_category']);
  Route::post('/categories/save-category', [AdminController::class, 'save_category'])->name('category.save');
  Route::get('/products', [AdminController::class, 'product']);
  Route::get('/add-product', [AdminController::class, 'add_product'])->name('add.product');
  Route::get('/edit-product/{id}', [AdminController::class, 'add_product']);
  Route::post('/products/save-product', [AdminController::class, 'save_product'])->name('product.save');
   Route::post('/del/gall', [AdminController::class, 'del_gallary'])->name('del.gal');
  Route::post('/products/delete', [AdminController::class,'productDelete'])->name('product.delete');

  Route::any('product/stock/create/{product_id}', [AdminController::class,'stockCreate'])->name('admin.products.stock.create');
  Route::post('product/add-to-stock/{product_id}', [AdminController::class,'stockAdd'])->name('admin.products.stock.add');
  Route::get('product/stock/{id}/', [AdminController::class,'stockLog'])->name('admin.products.stock.log');


  //Route::get('/profile/{id}', [AdminController::class,'detail'])->name('admin.users.detail');

  // kyc request
   // advertisement request
  Route::get('/advertisement/requests', [AdminController::class, 'adv_request']);
  Route::get('/advertisement/active', [AdminController::class, 'adv_request_log']);
  Route::post('/advertisement/requests/reject', [AdminController::class, 'adv_request_reject'])->name('advertisement.request.reject');
  Route::post('/advertisement/requests/accept', [AdminController::class, 'adv_request_accept'])->name('advertisement.request.accept');
  // advertisement request
     // token sale 
  Route::get('/token-sale', [CmsController::class, 'token_sale']); 
  Route::post('/update_token_sale', [CmsController::class, 'update_token_sale']);
      // token sale 
  Route::get('/allocation-content', [CMSController::class,'allocation_content']);
  Route::put('/update/allocationc/{id}', [CMSController::class, 'updateAllocationc'])->name('update.allocationc');
  Route::post('/del/nft/feature', [CMSController::class, 'del_nft_feature'])->name('del.nft.feature');
  Route::get('/our-clients', [CMSController::class,'our_clients'])->name('our.clients');
  Route::post('/add/clients', [CMSController::class,'addClients'])->name('add.clients');
  Route::get('/abouts', [CmsController::class, 'abouts'])->name('about.us');
  Route::post('/update-about', [CmsController::class, 'update_about'])->name('about.update');
    // banner
  Route::get('/add-banner', [CmsController::class, 'add_banner'])->name('add.banner');
      // Route::get('/banner', [CmsController::class, 'banners'])->name('banner.list');
  Route::post('/submit', [CmsController::class, 'save'])->name('banner.save'); 
  Route::get('/banner', [CmsController::class, 'update_banner']);
  Route::post('/banner-save', [CmsController::class, 'update'])->name('banner.update'); 
//join us
  Route::get('/Join', [CmsController::class, 'joins'])->name('join.list');
  Route::get('/add-join', [CmsController::class, 'add_join'])->name('add.join');
  Route::post('/join_submit', [CmsController::class, 'join_save'])->name('join.save'); 
  Route::get('/update-join/{id}', [CmsController::class, 'update_join'])->name('join.update');
  Route::post('/update_submit/{id}', [CmsController::class, 'join_update'])->name('join.update'); 
//rating
  Route::get('/icorating', [CmsController::class, 'icoratings'])->name('icorating.list');
  Route::get('/add-icorating', [CmsController::class, 'add_icorating'])->name('add.icorating');
  Route::post('/ico_submit', [CmsController::class, 'rating_save'])->name('icorating.save'); 
  Route::get('/update-icorating/{id}', [CmsController::class, 'update_icorating'])->name('icorating.update');
  Route::post('/rating-submit/{id}', [CmsController::class, 'icorating_update'])->name('icorating.update'); 
//feature
  Route::get('/feature', [CmsController::class, 'features'])->name('feature.list');
  Route::get('/add-feature', [CmsController::class, 'add_feature'])->name('add.feature');
  Route::post('/feature_submit', [CmsController::class, 'feature_save'])->name('save.feature'); 
  Route::get('/update-feature/{id}', [CmsController::class, 'update_feature'])->name('feature.update');
  Route::post('/feature-submit/{id}', [CmsController::class, 'feature_update'])->name('feature.update'); 
//smart_contract 
  Route::get('/Smart_contracts', [CmsController::class,'smart_contracts'])->name('smart_contract.list');
  Route::get('/update-smart_contract', [CmsController::class, 'update_smart_contract'])->name('smart_contract.update');
  Route::post('/updatee_submit', [CmsController::class, 'smart_contract_update'])->name('smart_contract.update'); 
       // trading details
  Route::get('/Tradings', [CmsController::class,'tradings'])->name('trading.list');
  Route::get('/update-tradings', [CmsController::class, 'update_trading'])->name('trading.update');
  Route::post('/trading_submit', [CmsController::class, 'trading_update'])->name('trading.update'); 
// token prices
  Route::get('/token', [CmsController::class, 'tokens'])->name('token.list');
  Route::get('/add-token', [CmsController::class, 'add_token'])->name('add.token');
  Route::post('/submit', [CmsController::class, 'token_save'])->name('token.save'); 
  Route::get('/update_tokens/{id}', [CmsController::class, 'update_token'])->name('token.update');
  Route::post('/token-submit/{id}', [CmsController::class, 'token_update'])->name('token.update'); 
// token distribution
  Route::get('/token_d', [CmsController::class, 'token_ds'])->name('token_d.list');
  Route::get('/add-token_d', [CmsController::class, 'add_token_d'])->name('add.token_d');
  Route::post('/submit', [CmsController::class, 'token_d_save'])->name('token_d.save'); 
  Route::get('/update_token_ds/{id}', [CmsController::class, 'update_token_d'])->name('token_d.update');
  Route::post('/token_d-submit/{id}', [CmsController::class, 'token_d_update'])->name('token_d.update'); 
//team
  Route::get('/team', [CmsController::class, 'teams'])->name('team.list');
  Route::get('/add-team', [CmsController::class, 'add_team'])->name('add.team');
  Route::post('/team_submit', [CmsController::class, 'team_save'])->name('team.save'); 
  Route::get('/update_teams/{id}', [CmsController::class, 'update_team'])->name('team.update');
  Route::post('/team-submit/{id}', [CmsController::class, 'team_update'])->name('team.update'); 
       //invester
  Route::get('/invester-board', [CmsController::class, 'invester_board'])->name('invester.list');
  Route::get('/add-invester', [CmsController::class, 'add_invester'])->name('add.invester');
  Route::post('/invester_submit', [CmsController::class, 'invester_save'])->name('invester.save'); 
  Route::get('/update_invester/{id}', [CmsController::class, 'update_invester'])->name('invester.update');
  Route::post('/invester-submit/{id}', [CmsController::class, 'invester_update'])->name('invester.update'); 
// blog
  Route::get('/blog', [CmsController::class, 'blogs'])->name('blog.list');
  Route::get('/add-blog', [CmsController::class, 'add_blog'])->name('add.blog');
  Route::post('/blog_submit', [CmsController::class, 'blog_save'])->name('blog.save'); 
  Route::get('/update_blogs/{id}', [CmsController::class, 'update_blog'])->name('blog.update');
  Route::post('/blog-submit/{id}', [CmsController::class, 'blog_update'])->name('blog.update');

  // articales
  Route::get('/articales', [CmsController::class, 'articales'])->name('articales.list');
  Route::get('/add-articales', [CmsController::class, 'add_articales'])->name('add.articales');
  Route::post('/articales_submit', [CmsController::class, 'articales_save'])->name('articales.save'); 
  Route::get('/update_articales/{id}', [CmsController::class, 'update_articales'])->name('articales.update');
  Route::post('/articales-submit/{id}', [CmsController::class, 'articales_update'])->name('articales.update');

  
  // QR upload 
  Route::get('/qr', [CmsController::class, 'UploadQr'])->name('qr.list');
  Route::get('/add-qr', [CmsController::class, 'add_qr'])->name('add.qr');
  Route::post('/qr_submit', [CmsController::class, 'qr_save'])->name('qr.save'); 
  Route::get('/update_qr/{id}', [CmsController::class, 'update_qr'])->name('qr.update');
  Route::post('/qr-submit/{id}', [CmsController::class, 'qr_update'])->name('qr.update'); 
// faq   
  Route::get('/faq', [CmsController::class, 'faqs'])->name('faq.list');
  Route::get('/add-faq', [CmsController::class, 'add_faq'])->name('add.faq');
  Route::post('/faq_submit', [CmsController::class, 'faq_save'])->name('faq.save'); 
  Route::get('/update_faqs/{id}', [CmsController::class, 'update_faq'])->name('faq.update');
  Route::post('/faq-submit/{id}', [CmsController::class, 'faq_update'])->name('faq.update'); 
  Route::post('/delete-faq', [CmsController::class, 'faq_delete']);
// roadmap
  Route::get('/roadmap', [CmsController::class, 'roadmaps'])->name('roadmap.list');
  Route::get('/add-roadmap', [CmsController::class, 'add_roadmap'])->name('add.roadmap');
  Route::post('/roadmap_submit', [CmsController::class, 'roadmap_save'])->name('roadmap.save'); 
  Route::get('/update_roadmaps/{id}', [CmsController::class, 'update_roadmap'])->name('roadmap.update');
  Route::post('/roadmap-submit/{id}', [CmsController::class, 'roadmap_update'])->name('roadmap.update');
  Route::get('/home-page', [CmsController::class, 'home_page_cms']);
  Route::get('/contact-us', [CmsController::class, 'contact_us'])->name('contact.us');
// service
  Route::get('/service', [CmsController::class, 'services'])->name('service.list');
  Route::get('/add-service', [CmsController::class, 'add_service'])->name('add.service');
  Route::post('/add/cms_details', [CmsController::class, 'add_cms_details']);
  Route::post('/service_submit', [CmsController::class, 'service_save'])->name('service.save'); 
  Route::get('/update_service/{id}', [CmsController::class, 'update_service'])->name('service.update');
  Route::post('/service-submit/{id}', [CmsController::class, 'service_update'])->name('service.update');
// projects
  Route::get('/projects', [CmsController::class, 'projects'])->name('projects.list');
  Route::get('/add-project', [CmsController::class, 'add_project'])->name('add.project'); 
  Route::post('/project_submit', [CmsController::class, 'project_save'])->name('project.save'); 
  Route::get('/update_project/{id}', [CmsController::class, 'update_project'])->name('project.update');
  Route::post('/project-submit/{id}', [CmsController::class, 'project_update'])->name('project.update');
  //add video slider
 Route::get('/video-sliders', [CmsController::class, 'videoSliders']);
 Route::get('/video-sliders/{id}', [CmsController::class, 'videoSliders']);
 Route::post('/video-slider-upload', [CmsController::class, 'uploadVideoSlider'])->name('upload.video.slider');
  //add video slider
 Route::get('/testimonials', [CmsController::class, 'testimonials']);
 Route::get('/testimonials/{id}', [CmsController::class, 'testimonials']);
 Route::post('/save/testimonials', [CmsController::class, 'saveTestimonails'])->name('save.testimonials');
 // kyc request
  Route::get('/kyc/requests', [AdminController::class, 'kyc_request']);
  Route::get('/kyc/requests/log', [AdminController::class, 'kyc_request_log']);
  Route::post('/kyc/requests/reject', [AdminController::class, 'kyc_request_reject'])->name('kyc.request.reject');
  Route::post('/kyc/requests/accept', [AdminController::class, 'kyc_request_accept'])->name('kyc.request.accept');
  // kyc request
// Add/ Remove Fund
Route::get('/add-remove-fund', [AdminController::class, 'add_remove_fund'])->name('add.remove.fund');
Route::get('/add-remove-fund-history', [AdminController::class, 'add_remove_fund_history'])->name('add.remove.fund.history');
 Route::post('getUserInfo', [AdminController::class, 'getUserInfo'])->name('get.user');
 Route::get('ajax-admin-deposits', [AdminController::class, 'ajax_admin_deposits']);
  Route::post('fundtranfer', [AdminController::class, 'fundtranfer'])->name('transfer.fund');
// Enquiry List
 Route::get('/enquiry-list', [AdminController::class, 'enquiryList'])->name('enquiry.list');
 Route::get('/get-enquiry-list', [AdminController::class, 'getEnquiryList']);
 Route::get('/view-message/{id}', [AdminController::class, 'viewMessage']);
// Emails & Norifications
 Route::get('/send-emails', [EmailController::class, 'send_emails'])->name('send.emails');
 Route::post('/compose/email', [EmailController::class, 'compose_email'])->name('compose.email');
 Route::get('/get-email-list', [EmailController::class, 'getEmailList']);
 Route::post('/announce/send', [EmailController::class, 'send_announcement'])->name('announce.send');
 Route::get('/get-announcement-list', [EmailController::class, 'getAnnouncementList']);
 Route::get('/announcement', [EmailController::class, 'announcements'])->name('announcements');
// Pin Management
    Route::get('/transaction/pin', [PinController::class,'transactionPins'])->name('transaction.pins');
    Route::post('/create/pin', [PinController::class,'create_pin'])->name('create.pins');
      Route::get('/pin_remove/{id}', [PinController::class,'pin_remove'])->name('pin_remove');
    Route::get('/transferred/pin', [PinController::class,'transferred_pins'])->name('transferred.pins');
    Route::get('/my-used-pin', [PinController::class,'my_used_pin']);
    Route::post('/transfer/pin', [PinController::class,'transferpin'])->name('transfer.pins');
    Route::get('/pin/requests', [PinController::class,'pinRequests'])->name('pin.requests');
    Route::post('/pin/reject', [PinController::class,'pinReject'])->name('pin.reject');
    Route::post('/pin/reject/delete', [PinController::class,'pinRejectDelete'])->name('pin.reject.delete');
    Route::post('/pin/reject/approve', [PinController::class,'pinRejectApprove'])->name('pin.reject.approve');
    Route::put('/unused/pins', [PinController::class,'updateWithdraw'])->name('unused.pins');
    Route::put('/used/pins', [PinController::class,'updateWithdraw'])->name('used.pins');
    Route::post('/update/password/user', [GeneralController::class, 'update_user_password'])->name('update.password.user');




// product pins transfer.pins
    Route::get('/product-pins', [PinController::class,'product_pins']);
    Route::post('/product/pin', [PinController::class,'generate_product_pin'])->name('product.pins');
    Route::get('/product-transfer/pin', [PinController::class,'product_transfer_pins'])->name('product_transfer.pins');
    Route::post('/product-transferred/pin', [PinController::class,'product_transferpin'])->name('transfer.pack.pins');
   
   Route::get('/product/pin-requests', [PinController::class,'pinProductRequests'])->name('pin.product.requests');
   Route::get('/used-product-pins', [PinController::class,'used_product_pins'])->name('used.product.pins');
   Route::post('/product/pin/approve', [PinController::class,'pinProductApprove'])->name('product.pin.approve');




/********Service Portal Routes***********/



Route::get('/service-category', [ServiceController::class,'serviceCategory']);
Route::post('/service-save', [ServiceController::class,'serviceCategorySave'])->name('save.category');
Route::put('/update/category/{id}', [ServiceController::class, 'update_category'])->name('update.category');

Route::get('/sub-category', [ServiceController::class,'subCategory']);
Route::post('/sub-category-save', [ServiceController::class,'serviceSubCategorySave'])->name('save.sub.category');
Route::put('/update/sub/category/{id}', [ServiceController::class, 'update_sub_category'])->name('update.sub.category');

Route::get('/viewdetails', [ServiceController::class,'viewdetails']);
Route::get('/view-service/{id}', [ServiceController::class,'view_service'])->name('view.service');
Route::post('/view-service/status', [ServiceController::class,'service_status'])->name('service_status');







/********Service Portal Routes***********/




  #order 
//   Route::post('orders', [AdminController::class,'changeStatus'])->name('admin.order.status');
//   
//   //Route::get('/rec-orders', [AdminController::class, 'rec_orders']);
//   
 


// admin order routes


 Route::get('/rec-orders', [OrderController::class,'allRecOrders']);
 Route::get('/ajax-rec-all-orders', [OrderController::class,'ajax_allrecorders']);
Route::get('order/info/{id}', [AdminController::class,'orderInfo'])->name('admin.rec.order.details');

Route::get('/orders', [OrderController::class, 'allOrders'])->name('admin.order.index');
Route::get('order/details/{id}', [AdminController::class,'orderDetails'])->name('admin.order.details');

Route::get('/ajax-all-orders', [OrderController::class,'ajax_orders']);

 Route::get('/pending-orders', [OrderController::class,'pendingOrders']);
 Route::get('/packaging-orders', [OrderController::class,'packagingOrders']);
 Route::get('/processing-orders', [OrderController::class,'processingOrders']);
 Route::get('/dispatched-orders', [OrderController::class,'dispatchedOrders']);
 Route::get('/delivered-orders', [OrderController::class,'deliveredOrders']);
 Route::get('/canceled-orders', [OrderController::class,'canceledOrders']);

 Route::get('/order/{order_id}', [OrderController::class,'orderDetails']);
  Route::put('/update/order/{id}', [OrderController::class, 'updateOrder'])->name('update.order');
  Route::post('markaspaid', [OrderController::class, 'markaspaidOrder'])->name('order.mark.paid');

//
Route::post('/order/status', [OrderController::class,'orderStatus'])->name('order.status');
Route::post('/pack/order/status', [OrderController::class,'packorderStatus'])->name('pack.order.status'); 
Route::get('/maintenance', [OrderController::class, 'CompleteMaintenance'])->name('admin.maintenance');
Route::get('/ajax-complete-maintenance', [OrderController::class,'ajax_complete_maintenance']);

Route::get('/recruitment', [OrderController::class, 'CompleteRecruitment'])->name('admin.recruitment');
Route::get('/ajax-complete-recruitment', [OrderController::class,'ajax_complete_recruitment']);
// 


 //guest admin order
Route::get('/guest-orders', [OrderController::class, 'allGuestOrders'])->name('admin.order.index');
Route::get('/ajax-guest-orders', [OrderController::class,'ajax_guestorders']);
Route::get('order/guest-details/{id}', [AdminController::class,'orderGuestDetails'])->name('admin.guest.order.details');
 Route::put('/update/guest/order/{id}', [OrderController::class, 'updateGuestOrder'])->name('update.guest.order');
Route::post('markaspaidguest', [OrderController::class, 'markaspaidOrderGuest'])->name('order.mark.paid.guest');

Route::get('/maintenance-guest', [OrderController::class, 'CompleteMaintenanceGuest'])->name('admin.maintenance.guest');
Route::get('/ajax-complete-maintenance-guest', [OrderController::class,'ajax_complete_maintenance_guest']);

Route::get('/upgrade_user_package', [AdminController::class,'upgrade_user_package']);

Route::get('/get_user_for_upgrade_package', [AdminController::class,'get_user_for_upgrade_package'])->name('get_user_for_upgrade_package');

Route::post('/upgarde_user_package_confirm', [AdminController::class,'upgarde_user_package_confirm'])->name('upgarde_user_package_confirm');

Route::get('/distribute_referal_and_level', [AdminController::class,'distribute_referal_and_level'])->name('distribute_referal_and_level');


Route::get('/ajax-rec-all-orders-by-admin', [OrderController::class,'ajax_allrecorders_by_admin']);
Route::get('/upgrade_package_by_admin_history', [OrderController::class,'OrderByAdmin']);
Route::get('/upgrade_user_rank', [AdminController::class,'upgrade_user_rank']);
Route::get('/upgrade_rank_by_admin_history', [AdminController::class,'upgarde_user_rank_history']);
Route::get('/get_user_for_upgrade_rank', [AdminController::class,'get_user_for_upgrade_rank'])->name('get_user_for_upgrade_rank');
Route::post('/upgarde_user_rank_confirm', [AdminController::class,'upgarde_user_rank_confirm'])->name('upgarde_user_rank_confirm');


Route::get('/add_investment_package', [PackageController::class, 'add_investment_package'])->name('add_investment_package');
   Route::get('/edit-investment-package/{id}', [PackageController::class, 'add_investment_package']);
 Route::post('package_investment_save', [PackageController::class, 'package_investment_save'])->name('package_investment_save');
 Route::get('/investment_package_list', [PackageController::class, 'investment_package_list'])->name('investment_package_list');



  Route::get('/add_round', [PackageController::class, 'add_round'])->name('add_round');
  Route::get('/edit_round/{id}', [PackageController::class, 'add_round']);
  Route::post('round_save', [PackageController::class, 'round_save'])->name('round_save');
  Route::get('round_list', [PackageController::class, 'round_list'])->name('round_list');

    Route::post('/withdraw/updateweb3/', [AdminController::class, 'repondWithdrawWeb3'])->name('withdraw.process.web3');
 
    Route::get('make_validator', [BlockChainController::class,'make_validator'])->name('make_validator');
    Route::post('store_validator', [BlockChainController::class,'store_validator'])->name('store_validator');
  
Route::get('/add_virtual_business', [AdminController::class,'add_virtual_business']);

 
Route::post('/add_virtual_business_confirm', [AdminController::class,'add_virtual_business_confirm'])->name('add_virtual_business_confirm');

Route::post('/view_account', [AdminController::class,'view_account'])->name('view_account');


});


Route::post('/back_to_admin_dashboard', [AdminController::class,'back_to_admin_dashboard'])->name('back_to_admin_dashboard');


});
?>