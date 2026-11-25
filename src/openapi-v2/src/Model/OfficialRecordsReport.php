<?php

namespace Vouchsafe\OpenAPI\V2\Model;

class OfficialRecordsReport
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * @var string
     */
    protected $state;
    /**
     * @var OfficialRecordsReportChecks
     */
    protected $checks;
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
    /**
     * @return OfficialRecordsReportChecks
     */
    public function getChecks(): OfficialRecordsReportChecks
    {
        return $this->checks;
    }
    /**
     * @param OfficialRecordsReportChecks $checks
     *
     * @return self
     */
    public function setChecks(OfficialRecordsReportChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
}