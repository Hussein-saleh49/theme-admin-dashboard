<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\TestmonialController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;



//============= front theme   

Route::controller(ThemeController::class)
    ->prefix("theme")
    ->name("theme.")
    ->group(function () {
        //==============HOME PAGE
        Route::get("/", "index")->name("index");
                //=================new sletter
            Route::Post("subscribe", " subscribeStore")->name("subscribe");
         //====================ABOUT PAGE
        Route::get("about", "about")->name("about");
        //====================SERVICE PAGE
        Route::get("service", "service")->name("service");
        //======================CONTACT PAGE
        Route::get("contact", "contact")->name("contact");
             //========== contact page
               Route::Post("contact", "contactStore")->name("contact.store");
       
    });

//================admin theme
Route::group(['prefix' => LaravelLocalization::setLocale()], function () {

    Route::prefix("admin")->controller(AdminController::class)->name("admin.")->group(function () {
            Route::middleware("auth")->group(function () {
                //=================admin home
                Route::get("/", "index")->name("index");
                //==========services
                Route::controller(ServiceController::class)->group(function(){
                    Route::resource("services",ServiceController::class);
                });
                //===============features
                Route::controller(FeatureController::class)->group(function(){
                    Route::resource("features",FeatureController::class);
                });
                //=================messages
                 Route::controller(MessageController::class)->group(function(){
                    Route::resource("messages",MessageController::class)->only(["index","show","destroy"]);
                });
                //==============subscribers
                 Route::controller(SubscriberController::class)->group(function(){
                    Route::resource("subscribers",SubscriberController::class)->only(["index","destroy"]);
                });
                //==============testmonials
                 Route::controller(TestmonialController::class)->group(function(){
                    Route::resource("testmonials",TestmonialController::class);
                });
                //==============settings
                 Route::controller(SettingController::class)->group(function(){
                    Route::resource("settings",SettingController::class)->only("index","update");
                });


            });

            require __DIR__ . '/auth.php';
        });

  

});

