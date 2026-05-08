<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HouseholdChoiceController extends Controller
{
    public function choice()
    {
        return view('households.choice');
    }
}
