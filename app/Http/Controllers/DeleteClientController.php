<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Support\Facades\Storage;

class DeleteClientController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function __invoke($id)
    {
        $client = Client::findOrFail($id);

        // Delete uploaded files from storage
        // foreach ($client->files as $file) {
        //     Storage::disk('local')->delete($file->path);
        //     $file->delete();
        // }

        // Delete related records
        $client->motor()->delete();

        $client->referee()->delete();

        $client->loan()->delete();


        // Delete profile photo
        if ($client->profile_photo_path) {
            Storage::disk('local')->delete($client->profile_photo_path);
        }


        // Finally delete client
        $client->delete();

        cache()->flush();
        return redirect()
            ->route('clients')
            ->with('toast', 'You just removed a client');
    }
}
