<?php

namespace Vouchsafe\OpenAPI\Model;

class OnlineFootprintVerificationReport
{
    /**
     * @var string
     */
    public string $state;
    /**
     * @var OnlineFootprintChecksAnyOf0|OnlineFootprintChecksAnyOf1
     */
    public $checks;
}