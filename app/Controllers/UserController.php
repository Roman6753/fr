<?php

namespace App\Controllers;

use App\Models\User;
use PHPFramework\Model;

class UserController extends BaseController
{

    public function register()
    {
        return view('user/register', [
            'title' => 'Register page',
        ]);
    }

    public function store()
    {

        $model = new User();

        $model -> loadData();

        if(!$model->validate()){
            session()->setFlash('error', 'Validation errors');
            session()->set('form_errors', $model->getErrors());
            session()->set('form_data', $model->attributes);
        } else {
            session()->setFlash('success', 'Successfully Validation');
        }

        response()->redirect('/register');


    }

    public function login()
    {
        return view('user/login', [
            'title' => 'Login page',
        ]);
    }

}