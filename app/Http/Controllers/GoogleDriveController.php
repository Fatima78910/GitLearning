<?php

namespace App\Http\Controllers;

use Google\Client;
use Google\Service\Drive;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GoogleDriveController extends Controller
{
    private function getGoogleClient()
    {
        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope(Drive::DRIVE_READONLY);
        $client->addScope(Drive::DRIVE_FILE);
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        return $client;
    }

 public function redirectToGoogle()
    {
    $client = $this->getGoogleClient();
    $state = Str::random(40);
    session(['google_oauth_state' => $state]);
    $client->setState($state);
    return redirect()->away($client->createAuthUrl());
    }

  public function handleGoogleCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect('/')
                ->with('error', 'Google authentication was cancelled.');
        }

        $state = session('google_oauth_state');  //create token to validate the request

        if (!$state || $request->input('state') !== $state) {
            return redirect('/')
                ->with('error', 'Invalid Google authentication state.');
        }

        $client = $this->getGoogleClient();

        $token = $client->fetchAccessTokenWithAuthCode(
            $request->input('code')
        );

        if (isset($token['error'])) {
            return redirect('/')
                ->with('error', 'Google authentication failed.');
        }

        // Save token temporarily in Laravel session
        session([
            'google_access_token' => $token
        ]);

        return redirect('/')
            ->with('success', 'Google Drive connected successfully!');
    }

  
public function showGooglePicker()
{
    $accessToken = session('google_access_token.access_token');

    if (!$accessToken) {
        return redirect()->route('google.connect');
    }

   return view('google-picker', [

    'accessToken' => $accessToken,
    'apiKey' => config('services.google.api.key'),
    'appId' => config('services.google.app.id'),
    ]);
}

}



