<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;



Route::get('/',[HomeController::class,'home'])->name('home');
Route::get('about',[HomeController::class,'about'])->name('about');
Route::get('service',[HomeController::class,'service'])->name('service');
Route::get('events',[HomeController::class,'events'])->name('events');
Route::get('menu',[HomeController::class,'menu'])->name('menu');
Route::get('booking',[HomeController::class,'booking'])->name('booking');
Route::get('blog',[HomeController::class,'blog'])->name('blog');
Route::get('team',[HomeController::class,'team'])->name('team');
Route::get('testimonial',[HomeController::class,'testimonial'])->name('testimonial');





Route::get('contact',[ContactController::class,'contact'])->name('contact');
Route::Post('contact-store',[ContactController::class,'store'])->name('contact.store'); 