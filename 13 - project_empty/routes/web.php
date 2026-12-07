<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['prefix' => 'admin', 'namespace' => 'Admin', 'as' => 'admin.'], function(){
    
    /** Formulário do login */
    Route::get('/', 'AuthController@showLoginForm')->name('login');
    Route::post('login', 'AuthController@login')->name('login.do');
    
    /** Rotas Protegidas */
    Route::group(['middleware' => ['auth']], function(){
        Route::get('home', 'AuthController@home')->name('home');
    });

    /** Lgout */
    Route::get('logout', 'AuthController@logout')->name('logout');
 });