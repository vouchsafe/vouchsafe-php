<?php

namespace Vouchsafe\OpenAPI\Model;

class CategoryMatchResult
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