<?php

use App\Http\Controllers\Admin\ContactsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FAQController;
use App\Http\Controllers\Admin\HomePage\FeaturedController;
use App\Http\Controllers\Admin\SiteConfigController;
use App\Http\Controllers\Admin\HomePage\SliderController;
use App\Http\Controllers\Admin\HomePage\VideoController;
use App\Http\Controllers\Admin\Property\AdminPropertiesController;
use App\Http\Controllers\Admin\Property\AdminPropertiesImages;
use App\Http\Controllers\Admin\Property\AdminPropertiesImagesController;
use App\Http\Controllers\Admin\Property\CategoriesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertiesController;
use App\Mail\ContactMessageMail;
use App\Mail\Welcome;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Twilio\Rest\Client;

# Site
Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/properties', [PropertiesController::class,'index'])->name('properties');
Route::get('/contact', [ContactController::class,'index'])->name('contact_us');
Route::post('/send-contact', [ContactController::class,'store'])->name('contact_us.store');
Route::get('/property-details/{id}', [PropertiesController::class,'property_details'])->name('property_details');


# Admin Dashboard
Route::middleware(['auth:sanctum',config('jetstream.auth_session'),'verified',])->group(function () {

    Route::prefix('dashboard')->group(function(){

    Route::get('/',[DashboardController::class,'index'])->name('dashboard');

    # Contacs
    Route::resource('contacts',ContactsController::class);
    Route::get('contacts/read/{id}',[ContactsController::class,'change_status'])->name('contacts.change_status');

    # Site Configs
    Route::get('/site-config',[SiteConfigController::class,'index'])->name('site-config.index');
    Route::post('/site-config/update',[SiteConfigController::class,'update'])->name('site-config.update');

    # FAQs 
    Route::resource('/faqs',FAQController::class);

    # Home Page
    Route::prefix('/homepage')->group(function(){

        Route::resource('/slider',SliderController::class);

        Route::get('/featured',[FeaturedController::class,'index'])->name('home.featured');
        Route::post('/featured/update',[FeaturedController::class,'update'])->name('home.featured.update');

        Route::get('/video',[VideoController::class,'index'])->name('home.video');
        Route::post('/video/update',[VideoController::class,'update'])->name('home.video.update');
        
    });

    # Properties
    Route::prefix('/properties')->group(function(){
        // Categories
        Route::resource('/categories',CategoriesController::class);
        // Properties
        Route::resource('/properties',AdminPropertiesController::class);
        // Images
        Route::resource('/properties_images',AdminPropertiesImagesController::class);

    });

});


});
