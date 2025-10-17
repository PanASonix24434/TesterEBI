<?php

 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MydidSso extends Controller
{

   
    public function keycloak()
    {

        $keycloakConfig = config('keycloak');

        $redirectUrl = $keycloakConfig['base_url'] . '/realms/' . $keycloakConfig['realm'] . '/protocol/openid-connect/auth';
        
        $queryParams = http_build_query([
            'client_id' => $keycloakConfig['client_id'],
            'redirect_uri' => $keycloakConfig['redirect_uri'],
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => bin2hex(random_bytes(16)), // Use CSRF token for security
            'nonce' => bin2hex(random_bytes(16)), // Generate a nonce for security
            'prompt' => 'login', // Optional: force login prompt
        ]);

        return redirect($redirectUrl . '?' . $queryParams);
    }

    public function getAccessTokenFromKeycloak($code)
    {
        $code = request('code');
        if (!$code) {
            return redirect('/login')->withErrors(['error' => 'Authorization code not provided']);
        }

        $keycloakConfig = config('keycloak');

        $client = new \GuzzleHttp\Client();
        try {

            $response = $client->post($keycloakConfig['base_url'] . '/realms/' . $keycloakConfig['realm'] . '/protocol/openid-connect/token', [
                'form_params' => [
                    'grant_type' => 'authorization_code',
                    'client_id' => $keycloakConfig['client_id'],
                    'client_secret' => $keycloakConfig['client_secret'],
                    'redirect_uri' => $keycloakConfig['redirect_uri'],
                    'code' => $code,
                ],
            ]);
            $responseData = json_decode($response->getBody()->getContents(), true);

            // dd('test');

            if (isset($responseData['access_token'])) {
                // Here you would typically handle the access token, e.g., store it in session or database
                session(['access_token' => $responseData['access_token']]);
                //return redirect('/home')->with('success', 'Logged in successfully');
                return $this->getUserInfoFromKeycloak(session('access_token'));
               
            } else {
                // 
                return "no access token";
            }
            
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // Handle the exception, log it, or return an error response
            return redirect('/login')->withErrors(['error' => 'Failed to retrieve access token']);
        }

    }

    public function getUserInfoFromKeycloak($accessToken)
    {

        $keycloakConfig = config('keycloak');
        $client = new \GuzzleHttp\Client();
        try {

            $response = $client->get($keycloakConfig['base_url'] . '/realms/' . $keycloakConfig['realm'] . '/protocol/openid-connect/userinfo', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                ],
            ]);
            $responseDataUser = json_decode($response->getBody()->getContents(), true);

            session(['user_info' => $responseDataUser]);

            return $responseDataUser;

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // Handle the exception, log it, or return an error response
            return redirect('/login')->withErrors(['error' => 'Failed to retrieve user info']);
        }

    }

    public function handleKeycloakCallback(Request $request)
    {
        $code = $request->get('code');
        if (!$code) {
            return redirect('/login')->withErrors(['error' => 'Authorization code not provided']);
        }

        $data_sso = $this->getAccessTokenFromKeycloak($code);

        if(!$data_sso) {
            return redirect('/login')->withErrors(['error' => 'Failed to retrieve SSO data']);
        }

        else {

            // check if user already exists in the database
            $user = \App\Models\User::where('username', $data_sso['nric'])->first();
            if ($user) {
                // User exists, log them in
                auth()->login($user);
                return redirect('/home')->with('success', 'Logged in successfully');
            }
            // User does not exist, redirect to registration page
            // You can also pass the SSO data to the registration page if needed
            // For example, you can store it in the session
            session(['user_info' => $data_sso]);
            return redirect('/register')->with('success', 'Logged in successfully');
        }
    }
}
