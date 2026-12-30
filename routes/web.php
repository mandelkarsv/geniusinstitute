<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;



/*
*
* Frontend Routes
*
* --------------------------------------------------------------------
*/
Route::group(['namespace' => 'App\Http\Controllers\Frontend', 'as' => 'frontend.'], function () {
    Route::get('/', 'FrontendController@index')->name('index');
    Route::get('/about-us', 'FrontendController@about')->name('about');
    Route::get('/vision-and-mission', 'FrontendController@visionmission')->name('visionmission');
    Route::get('/director-desk', 'FrontendController@directordesk')->name('directordesk');
    Route::get('/iit-jee', 'FrontendController@iitjee')->name('iitjee');
    Route::get('/neet-ug', 'FrontendController@neetug')->name('neetug');
    Route::get('/mht-cet', 'FrontendController@mhtcet')->name('mhtcet');
    Route::get('/state-board', 'FrontendController@stateboard')->name('stateboard');
    Route::get('/foundation', 'FrontendController@foundation')->name('foundation');
    Route::get('/result', 'FrontendController@result')->name('result');
    Route::get('/result-detail/{id}', 'FrontendController@resultDetail')->name('result-detail');
    Route::get('/blog', 'FrontendController@blog')->name('blog');
    Route::get('/gallery', 'FrontendController@gallery')->name('gallery');
    Route::get('/admission', 'FrontendController@admission')->name('admission');
    Route::get('/contact-us', 'FrontendController@contact')->name('contact');
    Route::resource('contact','ContactUsController');
});

/*
*
* Backend Routes
*
* --------------------------------------------------------------------
*/

//Route::redirect('/', 'admin/home');

Auth::routes(['register' => false]);

// Change Password Routes...
Route::get('change_password', 'App\Http\Controllers\Auth\ChangePasswordController@showChangePasswordForm')->name('auth.change_password');
Route::patch('change_password', 'App\Http\Controllers\Auth\ChangePasswordController@changePassword')->name('auth.change_password');
Route::get('/logout', 'App\Http\Controllers\Auth\LoginController@logout')->name('auth.logout');

Route::group(['namespace' => 'App\Http\Controllers', 'middleware' => ['auth'], 'prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::resource('permissions', 'Admin\PermissionsController');
    Route::delete('permissions_mass_destroy', 'Admin\PermissionsController@massDestroy')->name('permissions.mass_destroy');

    Route::resource('roles', 'Admin\RolesController');
    Route::delete('roles_mass_destroy', 'Admin\RolesController@massDestroy')->name('roles.mass_destroy');
   
    Route::resource('users', 'Admin\UsersController');
    Route::delete('users_mass_destroy', 'Admin\UsersController@massDestroy')->name('users.mass_destroy');
    
    Route::resource('profile','Admin\ProfileController');
    
    Route::resource('result','Admin\ResultController');
    Route::delete('result_mass_destroy', 'Admin\ResultController@massDestroy')->name('result.mass_destroy');  

    Route::resource('gallery','Admin\GalleryController');
    Route::delete('gallery_mass_destroy', 'Admin\GalleryController@massDestroy')->name('gallery.mass_destroy');  

});
