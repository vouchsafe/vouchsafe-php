<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class CreateTeamResponseCredentials implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Client secret for API authentication
     *
     * @var string
     */
    public string $clientSecret;
    /**
     * Client ID for API authentication
     *
     * @var string
     */
    public string $clientId;
    /**
     * @var string
     */
    public string $environment;
    /**
     * Name of the API key
     *
     * @var string
     */
    public string $name;
    public function definedProperties(): array
    {
        return ['clientSecret' => 'client_secret', 'clientId' => 'client_id', 'environment' => 'environment', 'name' => 'name'];
    }
}