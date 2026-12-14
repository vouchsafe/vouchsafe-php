<?php

namespace Vouchsafe\OpenAPI\Model;

class AuthenticateResponse
{
    /**
     * @var string
     */
    public string $accessToken;
    /**
     * @var string
     */
    public string $expiresAt;
    /**
     * Seconds until the token expires.
     *
     * @var int
     */
    public int $expiresIn;
}