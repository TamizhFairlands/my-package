<?php

use Illuminate\Support\Facades\Route;
use Tamizh\HelloPackage\Http\Controller\UserController;

Route::get('/hello', function () {
    return app('hello-package')->sayHello();
});
Route::get('/create',[UserController::class,'create']);
