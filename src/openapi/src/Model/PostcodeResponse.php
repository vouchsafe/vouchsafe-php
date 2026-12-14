<?php

namespace Vouchsafe\OpenAPI\Model;

class PostcodeResponse
{
    /**
     * Single-line addresses.
     *
     * @var list<string>
     */
    public array $addresses;
    /**
     * Structured addresses. Feed straight into POST /smart-lookups.
     *
     * @var list<PostcodeFormattedAddress>
     */
    public array $addressesFormatted;
}