<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

use App\Models\Cms;
use App\Models\Faq;
use App\Models\General;
use App\Models\OurClients;
use App\Models\Project;
use App\Models\TokenSetting;
use App\Models\Testimonial;
use App\Models\EStore\GeneralSetting;
use App\Models\EStore\Language;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //

            //   Paginator::defaultView('layouts.paginate');
 
        //Paginator::defaultSimpleView('layouts.paginate');
          
          Paginator::useBootstrap();

           Schema::defaultStringLength(191);
            $data['gen'] = General::find(1);
            $data['general'] = General::find(1);

          //  $data['point'] = TokenSetting::find(1);
            $data['cms'] = Cms::first();
            $data['language'] = Language::all();

        // $data['categories'] = \App\Models\EStore\Category::with(['allSubcategories','products'=> function($q){
        //     return $q->whereHas('categories')->whereHas('brand');
        // }, 'products.reviews', 'products.offer', 'products.offer.activeOffer'])->where('parent_id', null)->get();
        view()->share($data);

        view()->composer('admin.partials.sidenav', function ($view) {
            $view->with([
                'banned_users_count'           => \App\Models\EStore\User::banned()->count(),
                'email_unverified_users_count' => \App\Models\EStore\User::emailUnverified()->count(),
                'sms_unverified_users_count'   => \App\Models\EStore\User::smsUnverified()->count(),
                'pending_ticket_count'         => \App\Models\EStore\SupportTicket::whereIN('status', [0,2])->count(),
                'pending_deposits_count'       => \App\Models\EStore\Deposit::pending()->count(),

                'pending_orders_count'          => \App\Models\EStore\Order::where('status', 0)->where('payment_status',  '!=' ,0)->count(),
                'processing_orders_count'       => \App\Models\EStore\Order::where('status', 1)->where('payment_status','!=', 0)->count(),
                'dispatched_orders_count'       => \App\Models\EStore\Order::where('status', 2)->where('payment_status','!=', 0)->count()
            ]);
        });

        // $pages  = $seo = \App\Models\EStore\Frontend::where('data_keys', 'pages.element')->get();
        // view()->composer([$activeTemplate.'partials.header', $activeTemplate.'partials.footer'], function ($view) use($pages){
        //     $view->with([
        //         'pages' => $pages
        //     ]);
        // });


          
    }
}
