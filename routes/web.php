<?php

use Illuminate\Support\Facades\Route;



Route::get('/', \App\Http\Controllers\Main\IndexController::class)
    ->name('home');

require __DIR__ . '/auth.php';



Route::group(['namespace' => 'App\Http\Controllers\Main'], function () {
   Route::get('/', 'IndexController')->name('home');
});

Route::group(['namespace' => 'App\Http\Controllers\Admin', 'prefix' => 'admin', 'middleware' => ['auth', 'admin']], function () {

    Route::group(['namespace' => 'Main'], function () {
        Route::get('/', 'IndexController')->name('admin');
    });

    Route::group(['namespace' => 'Category', 'prefix' => 'category'], function () {
        Route::get('/', 'IndexController')->name('admin.category.index');
        Route::post('/store', 'Store')->name('admin.category.store');
        Route::patch('/update/{category}', 'Update')->name('admin.category.update');
        Route::delete('/destroy/{category}', 'Destroy')->name('admin.category.destroy');
    });

    Route::group(['namespace' => 'Tag', 'prefix' => 'tag'], function () {
        Route::get('/', 'IndexController')->name('admin.tag.index');
        Route::post('/store', 'Store')->name('admin.tag.store');
        Route::patch('/update/{tag}', 'Update')->name('admin.tag.update');
        Route::delete('/destroy/{tag}', 'Destroy')->name('admin.tag.destroy');
    });

    Route::group(['namespace' => 'Post', 'prefix' => 'Post'], function () {
        Route::get('/', 'IndexController')->name('admin.Post.index');
        Route::post('/store', 'Store')->name('admin.Post.store');
        Route::patch('/update/{post}', 'Update')->name('admin.Post.update');
        Route::delete('/destroy/{post}', 'Destroy')->name('admin.Post.destroy');
    });

    Route::group(['namespace' => 'User', 'prefix' => 'User'], function () {
        Route::get('/', 'IndexController')->name('admin.User.index');
        Route::post('/store', 'Store')->name('admin.User.store');
        Route::patch('/update/{user}', 'Update')->name('admin.User.update');
        Route::delete('/destroy/{user}', 'Destroy')->name('admin.User.destroy');
    });


});


