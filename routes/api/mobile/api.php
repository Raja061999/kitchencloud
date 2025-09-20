<?php

use Illuminate\Support\Facades\Route;

// Authentication Authorization
Route::group(['namespace' => 'Api\Mobile\Auth','controller' => 'MobileAuthController'], function () {
    Route::post('login'       , 'login');
    Route::post('loginOtp'    , 'loginOtp');
    Route::post('userDetails' , 'userDetails');
    Route::post('logout'      , 'logout');
});
// without authorization routes
Route::group(['namespace' => 'Api\Mobile'], function () {
    Route::group(['prefix' => 'branch'], function () {
        Route::get('branchDetails' , 'BranchController@list');
    });
    Route::group(['prefix' => 'products'], function () {
        Route::get('discountedProducts', 'ProductController@get_discounted_products');
        Route::get('highlyRated', 'ProductController@getHighlyRatedProducts');
        Route::post('addtocart'      , 'ProductController@get_addtocart_products');
    });
});

Route::group(['namespace' => 'Api\Mobile','prefix' => 'categories','controller' => 'CategoryController'], function () {
    Route::get('/allProducts', 'category_with_subCategory_with_products');
    Route::get('/specialMenu', 'special_menu_products');

});

//protected routes
// all routes should inside of Api/Mobile namespace
Route::group(['middleware'=>'mobileUser'],function(){
    // under api/Mobile controllers shold be following group
    Route::group(['namespace' => 'Api\Mobile'],function(){
        // branch details
        Route::group(['prefix' => 'branch','controller' => 'BranchController'], function () {
            Route::get('/list'     , 'branch_Details');
            Route::post('/seatShow', 'branch_seat_show');
        });
        //booking details
        Route::group(['prefix' => 'booking','controller' => 'BookingController' ], function () {
            Route::post('storeBooking'   , 'StoreBooking');
            Route::get('/bookedList'     , 'booked_details');
            Route::post('/cancelBooking' , 'cancel_booking');
        });
        // user details
        Route::group(['prefix' => 'user','controller' => 'BookingController'], function () {
            Route::get('getUserInfo'     , 'user_details');
            Route::post('getOtp'         , 'user_verify');
            Route::post('verifyOtp'      , 'verfication_check');
            Route::post('editUser'       , 'user_edit');
        });
        // product related details
        Route::group(['prefix' => 'products','controller' => 'ProductController'], function () {
            // favorites
            Route::get('getFavorites'    , 'getFavoritedProducts');
            Route::post('addToFavorites' , 'putFavoriteList');
            Route::post('getAddons'      , 'get_addons');
            // ratings
            Route::post('giveStarRating' , 'putStarRating');
        });
    });
    // under api/v1 controllers shold be following group
       Route::group(['namespace' => 'Api\Mobile'],function(){
            //Coupon Details
            Route::group(['prefix' => 'coupon'], function () {
                Route::get('list', 'CouponController@list');
                Route::post('apply', 'CouponController@apply');
            });

       Route::group(['prefix'=>'customer'],function(){
          Route::post('addAddress','CustomerController@add_new_address');
          Route::get('addressList','CustomerController@address_list');
          Route::post('editAddress','CustomerController@address_edit');
          Route::post('deleteAddress','CustomerController@address_delete');
       });

            //order details
        Route::group(['prefix' => 'order'], function () {
        // Route::get('list', 'OrderController@get_order_list');
           Route::get('orderList', 'OrderController@get_orders_list');
           Route::post('orderDetails', 'OrderController@get_order_details');
            Route::post('placeOrder', 'OrderController@place_order');
            Route::post('cancelOrder', 'OrderController@cancel_order');
        // Route::put('cancel', 'OrderController@cancel_order');
        // Route::get('track', 'OrderController@track_order');
        // Route::put('payment-method', w'OrderController@update_payment_method');
        });

    });

});
