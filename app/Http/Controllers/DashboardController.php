<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    public function __invoke(Request $request)
    {
        $clients_count = cache()->remember('dashboard_data', 60, function(){
            return Client::count();
        }); 

        $latest_clients = cache()->remember('latest_clients', 60, function(){
            return Client::latest()->select('id', 'name', 'profile_photo_path')->limit(3)->get();
        });
        return inertia()->render('Dashboard', [
            // counting clients and getting the latest 4 clients
            'clients_count' => $clients_count,
            'latest_clients' => $latest_clients
        ]);
    }
}
