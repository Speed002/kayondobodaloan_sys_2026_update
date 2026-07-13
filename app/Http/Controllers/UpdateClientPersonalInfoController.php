<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class UpdateClientPersonalInfoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function personal(Request $request, Client $client, $field){
        //this function updates all the fields
        // dd($client);
        $client->$field = $request->$field; //same as: $client->[name] = $request->[name]
        $client->save();
        cache()->forget('single_client' . $client->id);
        return redirect(route('client.show', $client))->with('toast', $field.' updated');
    }
}
