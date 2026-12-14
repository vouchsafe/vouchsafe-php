<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class VerifyPhotoIdPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $subType;
    /**
     * @var string|resource|\Psr\Http\Message\StreamInterface
     */
    public $front;
    /**
     * @var string|resource|\Psr\Http\Message\StreamInterface
     */
    public $back;
    /**
     * @var string
     */
    public string $countryCode;
    /**
     * @var string|resource|\Psr\Http\Message\StreamInterface
     */
    public $faceScan;
    public function definedProperties(): array
    {
        return ['subType' => 'sub_type', 'front' => 'front', 'back' => 'back', 'countryCode' => 'country_code', 'faceScan' => 'face_scan'];
    }
}