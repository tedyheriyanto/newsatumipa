<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountManagementController extends Controller
{
    public function aktifasi()
    {
        return view('account.signup',['title'=>'Test']);
    }
}
