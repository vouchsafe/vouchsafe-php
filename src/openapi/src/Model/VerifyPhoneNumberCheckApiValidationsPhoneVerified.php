<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class VerifyPhoneNumberCheckApiValidationsPhoneVerified implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * ISO 8601 timestamp for when the phone number was verified.
     *
     * @var string
     */
    public string $verifiedAt;
    /**
     * @var string
     */
    public string $status;
    public function definedProperties(): array
    {
        return ['verifiedAt' => 'verified_at', 'status' => 'status'];
    }
}