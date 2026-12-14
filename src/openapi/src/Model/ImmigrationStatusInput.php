<?php

namespace Vouchsafe\OpenAPI\Model;

class ImmigrationStatusInput
{
    /**
     * The type of eVisa verification to perform
     *
     * @var string
     */
    public string $subType;
    /**
     * @var ImmigrationStatusInputPayload
     */
    public ImmigrationStatusInputPayload $payload;
}