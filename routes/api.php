<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::prefix('auth')->group( function () {
    Route::post('/register', 'Api\Auth\AuthController@register');
    Route::post('/access', 'Api\Auth\AuthController@access');
    Route::post('/forget-password', 'Api\Auth\AuthController@forgetPassword')->name('password.email');
    Route::post('/reset-password', 'Api\Auth\AuthController@resetPassword')->name('password.reset');
    
    //social login
    Route::post('/facebook', 'Api\Auth\SocialController@facebook');
});



Route::group(['middleware' => 'auth:sanctum'], function () {
  
    Route::get('/me', 'Api\Auth\AuthController@me');
    Route::post('/logout', 'Api\Auth\AuthController@logout');

    Route::prefix('profile')->group( function () {
        //facebook get all pages
        Route::get('/fbPagesList', 'Api\User\UserController@fb_pages_list')->name('fb_pages_list');
    });

    
    
    //Accounts
    Route::get('/getAccountsList', 'Api\Account\AccountController@index')->name('get_accounts_list');
    Route::get('/getAccountsList/{tracking}', 'Api\Account\AccountController@show')->name('get_account_info');
    Route::post('account/new-fb-account', 'Api\Account\AccountController@newFbAccount')->name('new_account');

    //fb-auto-reply
    Route::get('/fb-auto-reply-list', 'Api\FbAutoReply\FbAutoReplyController@index')->name('get_fb_auto_reply_list');
    Route::post('/fb-auto-reply-list/new', 'Api\FbAutoReply\FbAutoReplyController@newFbAutoReply')->name('new_fb_auto_reply');
    Route::get('{id}/FbPosts', 'Api\FbAutoReply\FbAutoReplyController@getFbPosts')->name('get_fb_page_posts');
});

