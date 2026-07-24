<?php

use App\Http\Controllers\PaymentCallbackController;
use App\Livewire\Contact;
use App\Livewire\DoctorList;
use App\Livewire\DoctorShow;
use App\Livewire\Faq;
use App\Livewire\Home;
use App\Livewire\WaitingRoom;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/doctors', DoctorList::class)->name('doctors.index');
Route::get('/doctors/{doctorProfile}', DoctorShow::class)->name('doctors.show');
Route::get('/waiting-room', WaitingRoom::class)->name('waiting-room');
Route::get('/contact', Contact::class)->name('contact');
Route::get('/faq', Faq::class)->name('faq');

Route::get('/payment/callback', PaymentCallbackController::class)->name('payment.callback');
