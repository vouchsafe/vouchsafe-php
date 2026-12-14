<?php

namespace Vouchsafe\OpenAPI\Model;

class RightToRentInput
{
    /**
     * The type of eVisa verification to perform
     *
     * @var string
     */
    public string $subType;
    /**
     * @var RightToRentInputPayload
     */
    public RightToRentInputPayload $payload;
}