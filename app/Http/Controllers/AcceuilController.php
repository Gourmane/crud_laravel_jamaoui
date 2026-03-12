<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AcceuilController extends Controller
{
    function index(){
        $user = [
            ["id" => "1" , "nom" => "mostafa"]
        ];
        return view('acceuil' , compact('user'));
    }
}
