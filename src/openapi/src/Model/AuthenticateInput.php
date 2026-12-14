<?php

namespace Vouchsafe\OpenAPI\Model;

class AuthenticateInput
{
    /**
     * @var string
     */
    public string $clientId;
    /**
     * @var string
     */
    public string $clientSecret;
}