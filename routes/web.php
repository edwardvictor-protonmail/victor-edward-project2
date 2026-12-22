<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\ContactMessages;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::view('/about', 'about')->name('about');
Route::view('/projects', 'projects')->name('projects');
Route::view('/skills', 'skills')->name('skills');
Route::view('/contact', 'contact')->name('contact');

Route::post('/contact', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:150'],
        'subject' => ['required', 'string', 'max:150'],
        'message' => ['required', 'string', 'max:3000'],
    ]);

    ContactMessages::create($validated);

    return back()->with('success', 'Thanks for reaching out. I’ll get back to you soon.');
})->name('contact.store');
