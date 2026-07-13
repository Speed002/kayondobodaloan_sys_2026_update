<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Models\File;
use Illuminate\Http\Request;

class ClientShowController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    public function __invoke(Request $request, Client $client)
    {
        $s_client = cache()->remember('single_client' . $client->id , 60*60 , function() use ($client){
            return $client->load(['motor', 'loan', 'referee', 'files']);
        }); 
        // $s_client = $client->load(['motor', 'loan', 'referee', 'files']);
        // dd(number_format(1200000, 2, '.', ','));
        return inertia()->render('Client/Client', [
            'client' => ClientResource::make($s_client), // Keep the full client resource
            'motor'   => $s_client->motor,
            'loan'    => $s_client->loan,
            'referee' => $s_client->referee,
            'files' => $s_client->files
        ]);
    }
}
