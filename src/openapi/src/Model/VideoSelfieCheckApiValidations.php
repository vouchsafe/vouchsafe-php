<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class VideoSelfieCheckApiValidations implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Whether the face matches previously submitted evidence.
     * Only present in v2 verifications.
     *
     * @var VideoSelfieCheckApiValidationsFaceMatch
     */
    public VideoSelfieCheckApiValidationsFaceMatch $faceMatch;
    /**
     * @var VideoSelfieCheckApiValidationsRefereeDissimilarityCheck
     */
    public VideoSelfieCheckApiValidationsRefereeDissimilarityCheck $refereeDissimilarityCheck;
    /**
     * @var VideoSelfieCheckApiValidationsLivenessCheck
     */
    public VideoSelfieCheckApiValidationsLivenessCheck $livenessCheck;
    public function definedProperties(): array
    {
        return ['faceMatch' => 'face_match', 'refereeDissimilarityCheck' => 'referee_dissimilarity_check', 'livenessCheck' => 'liveness_check'];
    }
}