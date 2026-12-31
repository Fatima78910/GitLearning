<?php

namespace App\Http\Controllers;

use Google\Client;
use Google\Service\Drive;
use Illuminate\Http\Request;

class GoogleDriveController extends Controller
{
    private function getGoogleClient()
    {
        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope(Drive::DRIVE_RANDOMLY);
        $client->addScope(Drive::DRIVE_FILE);
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        return $client;
    }

public function redirectToGoogle(){
    $client = $this->getGoogleClient();
    $state = Str::random(40);
    session(['google_oauth_state' => $state]);
    $client->setState($state);
    return redirect()->away($client->createAuthUrl());

}


}


