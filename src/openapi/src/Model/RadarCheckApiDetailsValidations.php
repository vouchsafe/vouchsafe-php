<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RadarCheckApiDetailsValidations implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $notDisposableEmail;
    /**
     * Whether the identity matches any known fraudster records.
     *
     * @var RadarCheckApiDetailsValidationsNoKnownFraudsterMatch
     */
    public RadarCheckApiDetailsValidationsNoKnownFraudsterMatch $noKnownFraudsterMatch;
    /**
     * @var ValidationOutcomeApi
     */
    public ValidationOutcomeApi $normalVelocityDetected;
    public function definedProperties(): array
    {
        return ['notDisposableEmail' => 'not_disposable_email', 'noKnownFraudsterMatch' => 'no_known_fraudster_match', 'normalVelocityDetected' => 'normal_velocity_detected'];
    }
}