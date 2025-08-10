<?php

namespace App\Socialite\Fayda;

use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\User;
use Illuminate\Support\Facades\Http;

/**
 * Fayda Socialite Provider
 * Handles redirect to Fayda, token exchange, and user info retrieval.
 */
class Provider extends AbstractProvider
{
    protected $scopeSeparator = '';
    protected $scopes = ['openid', 'profile', 'email'];

    /**
     * Step 1: Where Laravel should send the user for Fayda login
     */
    protected function getAuthUrl($state)
    {
        return $this->buildAuthUrlFromBase(
            'http://localhost:8088/v1/esignet/oauth/v2/authorize',
            $state
        );
    }

    /**
     * Step 2: Fayda token endpoint
     */
    protected function getTokenUrl()
    {
        return 'http://localhost:8088/v1/esignet/oauth/v2/token';
    }

    /**
     * Step 3: Exchange the authorization code for an access token
     */
    protected function getTokenFields($code)
    {
        return array_merge(parent::getTokenFields($code), [
            'grant_type' => 'authorization_code',
        ]);
    }

    /**
     * Step 4: Fetch Fayda user details using the access token
     */
    protected function getUserByToken($token)
    {
        $response = Http::withToken($token)->get(
            'http://localhost:8088/v1/esignet/oidc/userinfo'
        );

        return $response->json();
    }

    /**
     * Step 5: Map Fayda's user data to Socialite's standard user object
     */
    protected function mapUserToObject(array $user)
    {
        return (new User())->setRaw($user)->map([
            'id'    => $user['sub'] ?? null,
            'name'  => $user['name'] ?? null,
            'email' => $user['email'] ?? null,
        ]);
    }
}
