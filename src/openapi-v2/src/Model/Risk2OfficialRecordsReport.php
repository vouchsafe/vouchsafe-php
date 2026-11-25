<?php

namespace Vouchsafe\OpenAPI\V2\Model;

use Vouchsafe\OpenAPI\V2\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\V2\Runtime\AdditionalPropertiesInterface;
class Risk2OfficialRecordsReport implements AdditionalPropertiesInterface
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
     * @var Risk2OfficialRecordsReportChecks
     */
    protected $checks;
    /**
     * @var string
     */
    protected $state;
    /**
     * @return Risk2OfficialRecordsReportChecks
     */
    public function getChecks(): Risk2OfficialRecordsReportChecks
    {
        return $this->checks;
    }
    /**
     * @param Risk2OfficialRecordsReportChecks $checks
     *
     * @return self
     */
    public function setChecks(Risk2OfficialRecordsReportChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
    /**
     * @return string
     */
    public function getState(): string
    {
        return $this->state;
    }
    /**
     * @param string $state
     *
     * @return self
     */
    public function setState(string $state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['checks' => ['checks', 'getChecks', 'setChecks'], 'state' => ['state', 'getState', 'setState']];
    }
}