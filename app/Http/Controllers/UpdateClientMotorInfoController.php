<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class UpdateClientMotorInfoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function __invoke(Request $request, Motor $motor, $field){
        //this function updates all the fields
        $motor->load('client');
        // dd($motor->common_set_key);
        $motor->$field = $request->$field; //same as: $client->[name] = $request->[name]
        $motor->save();
        // clears both motor and client, because motor data persists with registration
        cache()->forget("client.{$motor->client->id}");
        cache()->forget("motor.{$motor->id}");
        return back()->with('toast', $field .' updated successfully');
    }
}
