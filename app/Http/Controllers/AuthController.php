<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\EmailConfiguration;


class AuthController extends Controller
{


    public function initiateOAuth(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'organization'=>'required',
                'email' => 'required|email',
                'provider' => 'required|in:'.implode(',', array_keys(config('email_oauth.providers'))),
                'purpose' => 'required|string'
            ]);

            $provider = config("email_oauth.providers.{$validated['provider']}");

            if (!$provider) {
                return response()->json(['error' => 'Unsupported provider'], 400);
            }

            $config = EmailConfiguration::create([
                'organization_id' => $validated['organization'],
                'email' => $validated['email'],
                'provider' => $validated['provider'],
                'purpose' => $validated['purpose'],
                'status' => 'pending'
            ]);

            $authParams = array_merge(config('email_oauth.defaults'), [
                'client_id' => $provider['client_id'],
                'redirect_uri' => $provider['redirect_uri'],
                'scope' => $provider['scope'],
                'state' => $config->id
            ]);

            $authUrl = $provider['auth_url'] . '?' . http_build_query($authParams);
            return response()->json(['auth_url' => $authUrl]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation error',
                'messages' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('OAuth Initiation Error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to initiate OAuth process',
                'message' => $e->getMessage() // Only return message in development
            ], 500);
        }
    }



    public function oauthCallback(Request $request)
    {
        $code = $request->input('code');
        $state = $request->input('state');
        $error = $request->input('error');

        if ($error) {
            return redirect('/email-config?error=' . urlencode($error));
        }

        $config = EmailConfiguration::findOrFail($state);
        $provider = config("email_oauth.providers.{$config->provider}");

        // Exchange code for tokens
        $response = Http::asForm()->post($provider['token_url'], [
            'code' => $code,
            'client_id' => $provider['client_id'],
            'client_secret' => $provider['client_secret'],
            'redirect_uri' => $provider['redirect_uri'],
            'grant_type' => 'authorization_code'
        ]);

        if ($response->failed()) {
            return redirect('/email-config?error=token_exchange_failed');
        }

        // Save tokens
        $config->update([
            'access_token' => $response->json('access_token'),
            'refresh_token' => $response->json('refresh_token'),
            'token_expires_at' => $response->json('expires_in'),
            'status' => 'active'
        ]);
        return response()->json(['kill_popup'=>'kill_popup']);
    }
}
