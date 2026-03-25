<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\DonateForm;
use App\Livewire\FindDonor;

Route::get('/', function () {
    return view('home', ['title' => 'الرئيسية - نبض الحياة']);
})->name('home');

Route::get('/about', function () {
    return view('about', ['title' => 'عن المنصة - نبض الحياة']);
})->name('about');

Route::get('/contact', function () {
    return view('contact', ['title' => 'تواصل معنا - نبض الحياة']);
})->name('contact');

Route::post('/contact', function (\Illuminate\Http\Request $request) {
    App\Models\Contact::create($request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ]));
    return back()->with('success', 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً!');
})->name('contact.submit');

Route::get('/donate', DonateForm::class)->name('donate');
Route::get('/find-donor', FindDonor::class)->name('find-donor');

// Firebase Connection Test Route
Route::get('/firebase-test', function () {
    try {
        $auth = app('firebase.auth');
        return response()->json([
            'status' => 'success',
            'message' => 'Firebase Authentication is working! Connected successfully.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Error connecting to Firebase: ' . $e->getMessage(),
            'hint' => 'تأكد من أن ملف JSON الخاص بك موجود في المسار الصحيح: ' . base_path(env('FIREBASE_CREDENTIALS'))
        ], 500);
    }
});
