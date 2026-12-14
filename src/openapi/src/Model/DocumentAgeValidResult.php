<?php

namespace Vouchsafe\OpenAPI\Model;

class DocumentAgeValidResult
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