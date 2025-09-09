<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home.index');
Route::get('/order-items', 'App\Http\Controllers\OrderItemController@index')->name('orderItem.index');
Route::get('/order-items/create', 'App\Http\Controllers\OrderItemController@create')->name('orderItem.create');
Route::post('/order-items/save', 'App\Http\Controllers\OrderItemController@save')->name('orderItem.save');
Route::get('/order-items/{id}', 'App\Http\Controllers\OrderItemController@show')->name('orderItem.show');
Route::delete('/order-items/{id}', 'App\Http\Controllers\OrderItemController@destroy')->name('orderItem.destroy');
