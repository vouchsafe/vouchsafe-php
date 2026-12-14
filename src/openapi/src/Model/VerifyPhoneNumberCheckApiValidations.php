<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class VerifyPhoneNumberCheckApiValidations implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Present only when the phone number has been verified.
     * Otherwise undefined.
     *
     * @var VerifyPhoneNumberCheckApiValidationsPhoneVerified
     */
    public VerifyPhoneNumberCheckApiValidationsPhoneVerified $phoneVerified;
    public function definedProperties(): array
    {
        return ['phoneVerified' => 'phone_verified'];
    }
}