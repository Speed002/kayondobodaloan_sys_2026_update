<?php

namespace App\Http\Controllers;

use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Models\Motor;

class ClientMotorcycleController extends Controller
{
    public function __construct(){

        $this->middleware(['auth']);
    }
    public function __invoke(Client $client, Motor $motor)
    {
        // clear cache
        cache()->forget('single_client' . $client->id);
        cache()->forget("client.{$client->id}");

        $commonSetKey = $motor->common_set_key;

        $clientData = cache()->remember(
            "client.{$client->id}",
            now()->addMinutes(10),
            function () use ($client) {
                $client->load('files', 'motor');
                return ClientResource::make($client);
            }
        );

        $motorData = cache()->remember(
            "motor.{$motor->id}",
            now()->addMinutes(10),
            fn () => $motor
        );

        $loanData = cache()->remember(
            "loan.{$commonSetKey}",
            now()->addMinutes(10),
            function () use ($client, $commonSetKey) {
                return $client->loan()
                    ->where('common_set_key', $commonSetKey)
                    ->get();
            }
        );

        $refereeData = cache()->remember(
            "referee.{$commonSetKey}",
            now()->addMinutes(10),
            function () use ($client, $commonSetKey) {
                return $client->referee()
                    ->where('common_set_key', $commonSetKey)
                    ->get();
            }
        );

        $filesData = cache()->remember(
            "client.files.{$client->id}",
            now()->addMinutes(10),
            function () use ($client) {
                return $client->files;
            }
        );

        return inertia()->render('Client/ClientMotor', [
            'client'       => $clientData,
            'single_motor' => $motorData,
            'loan'         => $loanData,
            'referee'      => $refereeData,
            'files'        => $filesData,
        ]);
    }
}
