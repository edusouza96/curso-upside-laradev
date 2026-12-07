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
Route::resourceVerbs([
    'create' => 'cadastro',
    'edit' => 'editar',
]);

Route::get('/', function () {
    return view('welcome');
});

// Route::view('/form', 'form');

Route::get('/users/1', 'UserController@index');
Route::get('/getData', 'UserController@getData');

Route::post('/postData', 'UserController@postData');

Route::put('/users/1', 'UserController@testPut');
Route::patch('/users/1', 'UserController@testPatch');

Route::delete('/users/1', 'UserController@destroy'); 

Route::match(['put', 'patch'], '/users/2', 'UserController@testMatch');
Route::any('/users', 'UserController@any'); 

Route::get('/posts/premium', 'PostController@premium');
Route::resource('posts', 'PostController');

Route::fallback(function(){
    echo "<h1>Ooops! Seja muito bem vindo a nossa página 404. Nenhum registro foi encontrado</h1>";
});

Route::redirect('/users/add', url('/form'), 301);

Route::get('/artigo', 'PostController@index')->name('posts.index');
Route::get('/artigo/index', 'PostController@indexRedirect')->name('posts.indexRedirect');

Route::get('/users/{id}/comments/{comment?}', 'UserController@userComments')->where(['id' => '[0-9]+' , 'comment' => '[a-zA-Z0-9]+']);

Route::get('/users/3', 'UserController@inspect')->name('inspect');

Route::prefix('admin')->group(function(){
    Route::view('/form', 'form');
});

Route::name('admin.posts.')->group(function(){
    Route::get('/admin/posts/index', 'PostController@index')->name('index');
    Route::get('/admin/posts', 'PostController@show')->name('show');
});

Route::middleware(['throttle:10,1'])->group(function(){
    Route::view('/form', 'form');
});

Route::namespace('Admin')->group(function(){
    Route::get('/users', 'UserController@index');
});

Route::group([
    'namespace' => 'Admin',
    'prefix' => 'admin',
    'middleware' => ['throttle:0,1'],
    'as' => 'admin.'
], function(){
    Route::resource('users', 'UserController');
});