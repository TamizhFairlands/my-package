<?php
namespace Tamizh\HelloPackage\Http\Controller;
use Illuminate\Http\Request;
use Tamizh\HelloPackage\Models\User;

class UserController {
    public function create(){
        return view('hello::sample.index');
    }
}