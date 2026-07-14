<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Storage;

class UpdateClientPhotoController extends Controller
{
    public function __construct(){
        $this->middleware(['auth']);
    }

public function __invoke(Request $request, Client $client)
    {
        $request->validate([
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Delete old photo if it exists
        if (
            $client->profile_photo_path &&
            Storage::disk('public')->exists($client->profile_photo_path)
        ) {
            Storage::disk('public')->delete($client->profile_photo_path);
        }

        // Store new photo
        $path = $request->file('photo')->store('client-photos', 'public');

        $client->update([
            'profile_photo_path' => $path,
        ]);
        // clear cache
        // cache()->forget('single_client' . $client->id);
        cache()->flush();

        return back()->with('success', 'Profile photo updated successfully.');
    }
}
