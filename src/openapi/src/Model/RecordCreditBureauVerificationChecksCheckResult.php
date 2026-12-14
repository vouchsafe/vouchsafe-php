<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RecordCreditBureauVerificationChecksCheckResult implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CheckResult
     */
    public CheckResult $iDENTITYMATCH;
    /**
     * @var CheckResult
     */
    public CheckResult $rESIDENCYMATCH;
    public function definedProperties(): array
    {
        return ['iDENTITYMATCH' => 'IDENTITY_MATCH', 'rESIDENCYMATCH' => 'RESIDENCY_MATCH'];
    }
}