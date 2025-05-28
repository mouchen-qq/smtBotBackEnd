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
    Route::post('/login-to-facebook', 'Api\Auth\SocialController@loginByFacebook');
    Route::post('/connect-to-facebook', 'Api\Auth\SocialController@connectByFacebook')->middleware('auth:sanctum');
});



Route::group(['middleware' => 'auth:sanctum'], function () {
  

    Route::prefix('profile')->group( function () {
        
        Route::get('/me', 'Api\Auth\AuthController@me');
        Route::post('/logout', 'Api\Auth\AuthController@logout');

        //facebook get all pages
        Route::get('/fbPagesList', 'Api\User\UserController@fb_pages_list')->name('fb_pages_list');
    });

    //Accounts
    Route::get('/getAccountsList', 'Api\Account\AccountController@index')->name('get_accounts_list');
    Route::get('/getAccountsList/{tracking}', 'Api\Account\AccountController@show')->name('get_account_info');
    Route::post('account/new-fb-account', 'Api\Account\AccountController@newFbAccount')->name('create.account');
    Route::delete('account/{id}', 'Api\Account\AccountController@delete')->name('delete.account');

    //fb-auto-reply
    
    
    
    Route::prefix('/fb-auto-reply-list/{tracking}')->group( function () {
        //facebook get all pages
        Route::get('/', 'Api\FbAutoReply\FbAutoReplyController@index')->name('auto_reply_list');
        Route::get('/{id}', 'Api\FbAutoReply\FbAutoReplyController@show')->name('auto_reply_list.show');
        Route::post('/{id}', 'Api\FbAutoReply\FbAutoReplyController@update')->name('auto_reply_list.update');
    });  
    Route::post('/fb-auto-reply/{id}/active', 'Api\FbAutoReply\FbAutoReplyController@updateActiveStatus')->name('auto_reply_list.update.active');
    Route::delete('/fb-auto-reply/{id}', 'Api\FbAutoReply\FbAutoReplyController@delete')->name('auto_reply_list.delete');
    Route::post('/fb-auto-reply/{tracking}/new', 'Api\FbAutoReply\FbAutoReplyController@create')->name('auto_reply_list.create');

    Route::get('{id}/FbPosts', 'Api\FbAutoReply\FbAutoReplyController@getFbPosts')->name('get_fb_page_posts');
});


Route::get('/facebook/webhook', 'Api\Webhook\Facebook\FacebookWebhookController@handleWebhook')->name('facebook.webhook');
Route::post('/facebook/webhook', 'Api\Webhook\Facebook\FacebookWebhookController@handleWebhook')->name('facebook.webhook');
