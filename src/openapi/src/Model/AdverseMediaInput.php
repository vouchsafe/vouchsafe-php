<?php

namespace Vouchsafe\OpenAPI\Model;

class AdverseMediaInput
{
    /**
     * Given name
     *
     * @var string
     */
    public string $firstName;
    /**
     * Middle name(s), space-separated. Including middle names improves search precision.
     *
     * @var string
     */
    public string $middleNames;
    /**
     * Family name
     *
     * @var string
     */
    public string $lastName;
    /**
     * City, county, or country. Strongly recommended: including a location significantly improves
     * search precision and reduces false positives for common names.
     *
     * @var string
     */
    public string $location;
    /**
     * Adversity score threshold (0–100). Articles scoring at or above this value are
     * treated as strong matches and will cause the check to fail. Defaults to 70.
     *
     * @var float
     */
    public float $threshold;
}