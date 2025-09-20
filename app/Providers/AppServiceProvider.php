<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Model\BusinessSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use App\Model\Copy_right;
use Illuminate\Support\Facades\DB;
use App\Model\SocialMedia;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('App\Interfaces\Web\PaymentInterface','App\Repositories\Web\Paymentrepository');
        $this->app->bind('App\Interfaces\Web\SslCommerzPaymentInterface','App\Repositories\Web\SslCommerzPaymentRepository');
        $this->app->bind('App\Interfaces\Web\PaypalPaymentInterface','App\Repositories\Web\PaypalPaymentRepository');
        $this->app->bind('App\Interfaces\Web\StripePaymentInterface','App\Repositories\Web\StripePaymentRepository');
        $this->app->bind('App\Interfaces\Web\RazorPayInterface','App\Repositories\Web\RazorPayRepository');
        $this->app->bind('App\Interfaces\Web\InternalPointPayInterface','App\Repositories\Web\InternalPointPayRepository');
        $this->app->bind('App\Interfaces\Web\PaystackInterface','App\Repositories\Web\PaystackRepository');
        $this->app->bind('App\Interfaces\Web\SenangPayInterface','App\Repositories\Web\SenangRepository');
        $this->app->bind('App\Interfaces\Web\BkashPaymentInterface','App\Repositories\Web\BkashPaymentrepository');
        $this->app->bind('App\Interfaces\Web\MercadoPagoInterface','App\Repositories\Web\MercadoPagoRepository');
        $this->app->bind('App\Interfaces\Web\FlutterwaveInterface','App\Repositories\Web\Flutterwaverepository');
        $this->app->bind('App\Interfaces\Web\PaymobInterface','App\Repositories\Web\PaymobRepository');
        $this->app->bind('App\Interfaces\Web\BranchInterface','App\Repositories\Web\BranchRepository');
        $this->app->bind('App\Interfaces\Web\CouponInterface','App\Repositories\Web\CouponRepository');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        try {
            $timezone = BusinessSetting::where(['key' => 'time_zone'])->first();
            if (isset($timezone)) {
                config(['app.timezone' => $timezone->value]);
                date_default_timezone_set($timezone->value);
            }
            View::composer('*', function ($view) {
                $user = Auth::guard('admin')->user();
                $userPermissions = $user ? $user->getAllPermissions()->pluck('name')->toArray() : [];
                $copyright = Copy_right::first();
                $socialmedia = SocialMedia::all();
                $openingTiming = DB::table('branches')->where('id', 1)->select('weekday_op_time', 'Weekday_cl_time', 'Weekend_op_time', 'Weekend_cl_time', 'address', 'address')->first();
                $view->with(['userPermissions' => $userPermissions, 'copyright' => $copyright, 'openings' => $openingTiming,'socialmedia' => $socialmedia]);
            });
        }catch(\Exception $exception){}
        Paginator::useBootstrap();
    }
}





