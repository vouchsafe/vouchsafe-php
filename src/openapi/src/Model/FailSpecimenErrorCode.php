<?php

namespace Vouchsafe\OpenAPI\Model;

class FailSpecimenErrorCode
{
    /**
     * @var string
     */
    public string $status;
    /**
     * @var list<string>
     */
    public array $failedReasons;
}