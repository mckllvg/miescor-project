<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RequestApprovalController;

Route::get('/', function () {
    return redirect('/admin');
});



