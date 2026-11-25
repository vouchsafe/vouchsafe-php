<?php

namespace Vouchsafe\OpenAPI\V2\Model;

use Vouchsafe\OpenAPI\V2\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\V2\Runtime\AdditionalPropertiesInterface;
class Risk2AmlReportChecks implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * @var AmlCheckResult
     */
    protected $aMLSANCTIONSCHECK;
    /**
     * @return AmlCheckResult
     */
    public function getAMLSANCTIONSCHECK(): AmlCheckResult
    {
        return $this->aMLSANCTIONSCHECK;
    }
    /**
     * @param AmlCheckResult $aMLSANCTIONSCHECK
     *
     * @return self
     */
    public function setAMLSANCTIONSCHECK(AmlCheckResult $aMLSANCTIONSCHECK): self
    {
        $this->initialized['aMLSANCTIONSCHECK'] = true;
        $this->aMLSANCTIONSCHECK = $aMLSANCTIONSCHECK;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['aMLSANCTIONSCHECK' => ['AML_SANCTIONS_CHECK', 'getAMLSANCTIONSCHECK', 'setAMLSANCTIONSCHECK']];
    }
}