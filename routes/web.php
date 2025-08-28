<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;


Route::get ('create-test-user', function(){
    $user = User::create ([
        'ime' => 'Mijo ',
        'prezime' => 'Marković',
    ]);
    
    return $user;
});