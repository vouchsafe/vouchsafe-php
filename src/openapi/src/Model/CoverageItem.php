<?php

namespace Vouchsafe\OpenAPI\Model;

class CoverageItem
{
    /**
     * Machine-readable identifier for this item, which can be passed to other endpoints as a `sub_type` where supported.
     *
     * @var string|null
     */
    public ?string $id;
    /**
     * Display name, e.g. "Passport", "ConnectID"
     *
     * @var string
     */
    public string $name;
    /**
     * @var string
     */
    public string $type;
    /**
     * Two-letter country codes this item is supported in, or an empty array if it's supported globally
     *
     * @var list<string>
     */
    public array $countryCodes;
    /**
     * Provider logo/icon URL, or null if none exists
     *
     * @var string|null
     */
    public ?string $image;
}