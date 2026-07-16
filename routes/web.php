<?php

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userController;
use App\Http\Controllers\ContactController; // Our new phonebook controller

Route::get('/', [UserController::class, 'index']);

Route::get('/login', [userController::class, 'showLogin']);
Route::post('/login', [userController::class, 'loginUser']);

Route::get('/home', [userController::class, 'home']);

Route::post('/register', [userController::class, "register"]);

Route::get('/test', function() {
    return User::get(); //fetching all items in a table
});

// ─────────────────────────────────────────────────────────────────────────────
// PHONEBOOK ROUTES
//
// We manually define only the routes we need (index, create, store, destroy).
// Each route maps an HTTP method + URL pattern to a Controller method.
//
// Route naming with ->name('...'):
//   Naming a route means you can reference it anywhere by name instead of
//   hardcoding the URL. For example:
//     route('phonebook.index')  →  generates '/phonebook'
//   If you ever change the URL, you only update it HERE — not in every view.
// ─────────────────────────────────────────────────────────────────────────────

// GET /phonebook → ContactController@index → shows the contact list
Route::get('/phonebook', [ContactController::class, 'index'])->name('phonebook.index');

// GET /phonebook/create → ContactController@create → shows the "Add Contact" form
Route::get('/phonebook/create', [ContactController::class, 'create'])->name('phonebook.create');

// POST /phonebook → ContactController@store → saves a new contact to the database
Route::post('/phonebook', [ContactController::class, 'store'])->name('phonebook.store');

// DELETE /phonebook/{contact} → ContactController@destroy → deletes one contact
// {contact} is a Route Parameter — the value in the URL (e.g., the contact's id)
// Laravel uses "Route Model Binding" to auto-fetch the Contact record for us.
Route::delete('/phonebook/{contact}', [ContactController::class, 'destroy'])->name('phonebook.destroy');