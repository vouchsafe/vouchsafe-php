<?php

namespace Vouchsafe\OpenAPI\V2\Model;

use Vouchsafe\OpenAPI\V2\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\V2\Runtime\AdditionalPropertiesInterface;
class OfficialRecordsReportChecks implements AdditionalPropertiesInterface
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
     * @var CheckResult
     */
    protected $rESIDENCYMATCH;
    /**
     * @var CheckResult
     */
    protected $iDENTITYMATCH;
    /**
     * @return CheckResult
     */
    public function getRESIDENCYMATCH(): CheckResult
    {
        return $this->rESIDENCYMATCH;
    }
    /**
     * @param CheckResult $rESIDENCYMATCH
     *
     * @return self
     */
    public function setRESIDENCYMATCH(CheckResult $rESIDENCYMATCH): self
    {
        $this->initialized['rESIDENCYMATCH'] = true;
        $this->rESIDENCYMATCH = $rESIDENCYMATCH;
        return $this;
    }
    /**
     * @return CheckResult
     */
    public function getIDENTITYMATCH(): CheckResult
    {
        return $this->iDENTITYMATCH;
    }
    /**
     * @param CheckResult $iDENTITYMATCH
     *
     * @return self
     */
    public function setIDENTITYMATCH(CheckResult $iDENTITYMATCH): self
    {
        $this->initialized['iDENTITYMATCH'] = true;
        $this->iDENTITYMATCH = $iDENTITYMATCH;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['rESIDENCYMATCH' => ['RESIDENCY_MATCH', 'getRESIDENCYMATCH', 'setRESIDENCYMATCH'], 'iDENTITYMATCH' => ['IDENTITY_MATCH', 'getIDENTITYMATCH', 'setIDENTITYMATCH']];
    }
}