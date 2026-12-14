<?php

namespace Vouchsafe\OpenAPI\Model;

class RightToWorkInput
{
    /**
     * The type of eVisa verification to perform
     *
     * @var string
     */
    public string $subType;
    /**
     * @var RightToWorkInputPayload
     */
    public RightToWorkInputPayload $payload;
}