<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientCreateController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    public function index(){
       return inertia()->render('Client/Create');
    }
}
