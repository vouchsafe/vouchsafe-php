<?php

namespace Vouchsafe\OpenAPI\V2\Model;

use Vouchsafe\OpenAPI\V2\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\V2\Runtime\AdditionalPropertiesInterface;
class Risk2OnlineFootprintReportChecks implements AdditionalPropertiesInterface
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
     * @var OnlineFootprintCheckResult
     */
    protected $pHONESCORE;
    /**
     * @var OnlineFootprintCheckResult
     */
    protected $eMAILSCORE;
    /**
     * @return OnlineFootprintCheckResult
     */
    public function getPHONESCORE(): OnlineFootprintCheckResult
    {
        return $this->pHONESCORE;
    }
    /**
     * @param OnlineFootprintCheckResult $pHONESCORE
     *
     * @return self
     */
    public function setPHONESCORE(OnlineFootprintCheckResult $pHONESCORE): self
    {
        $this->initialized['pHONESCORE'] = true;
        $this->pHONESCORE = $pHONESCORE;
        return $this;
    }
    /**
     * @return OnlineFootprintCheckResult
     */
    public function getEMAILSCORE(): OnlineFootprintCheckResult
    {
        return $this->eMAILSCORE;
    }
    /**
     * @param OnlineFootprintCheckResult $eMAILSCORE
     *
     * @return self
     */
    public function setEMAILSCORE(OnlineFootprintCheckResult $eMAILSCORE): self
    {
        $this->initialized['eMAILSCORE'] = true;
        $this->eMAILSCORE = $eMAILSCORE;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['pHONESCORE' => ['PHONE_SCORE', 'getPHONESCORE', 'setPHONESCORE'], 'eMAILSCORE' => ['EMAIL_SCORE', 'getEMAILSCORE', 'setEMAILSCORE']];
    }
}