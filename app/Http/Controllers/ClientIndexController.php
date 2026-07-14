<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientIndexController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    public function __invoke(Request $request)
    {
        $search = $request->input('search', '');
        $page = $request->has('search') ? 1 : $request->input('page', 1);
        // clear the cache
        // cache()->flush();
        // just cache for a small time...
        $clients = cache()->remember(
            "clients.{$search}.page.{$page}",
            now()->addMinutes(10),
            function () use ($search, $page) {
                $query = Client::latest()->with(['motor', 'referee', 'loan', 'files'])->select('id', 'name', 'profile_photo_path');

                if ($search) {
                    $query->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($search) . '%']);
                }

                return $query->paginate(18, ['*'], 'page', $page);
            }
        );
        // abort(429);
        // dd($clients);
        return inertia()->render('Client/Clients', [
            'clients' => ClientResource::collection($clients),
            'search' => $search
        ]);
    }


}
