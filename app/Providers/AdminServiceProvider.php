<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AdminServiceProvider extends ServiceProvider
{
        /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('App\Interfaces\Admin\AuthenticationInterface','App\Repositories\Admin\AuthenticationRepository');
        $this->app->bind('App\Interfaces\Admin\FeedbackInterface','App\Repositories\Admin\FeedbackRepository');
        $this->app->bind('App\Interfaces\Admin\HomeFeedbackInterface','App\Repositories\Admin\HomeFeedbackRespository');
        $this->app->bind('App\Interfaces\Admin\UserInterface','App\Repositories\Admin\UserRepository');
        $this->app->bind('App\Interfaces\Admin\RoleInterface','App\Repositories\Admin\RoleRepository');
        $this->app->bind('App\Interfaces\Admin\PermissionInterface','App\Repositories\Admin\PermissionRepository');
        $this->app->bind('App\Interfaces\Admin\CategoryInterface','App\Repositories\Admin\CategoryRepository');
        $this->app->bind('App\Interfaces\Admin\GalleryInterface','App\Repositories\Admin\GalleryRepository');
        $this->app->bind('App\Interfaces\Admin\ProductInterface','App\Repositories\Admin\ProductRepository');
        $this->app->bind('App\Interfaces\Admin\BranchInterface','App\Repositories\Admin\BranchRepository');
        $this->app->bind('App\Interfaces\Admin\AttributeInterface', 'App\Repositories\Admin\AttributeRepository');
        $this->app->bind('App\Interfaces\Admin\BookingInterface','App\Repositories\Admin\BookingRepository');
        $this->app->bind('App\Interfaces\Admin\BusinessSettingsInterface','App\Repositories\Admin\BusinessSettingsRepository');
        $this->app->bind('App\Interfaces\Admin\SystemInterface','App\Repositories\Admin\SystemRepository');
        $this->app->bind('App\Interfaces\Admin\CouponInterface','App\Repositories\Admin\CouponRepository');

    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
