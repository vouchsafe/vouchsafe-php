<?php

namespace Vouchsafe\OpenAPI\V2\Model;

use Vouchsafe\OpenAPI\V2\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\V2\Runtime\AdditionalPropertiesInterface;
class Risk2OfficialRecordsReportChecks implements AdditionalPropertiesInterface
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
     * @var OfficialRecordsCheckResult
     */
    protected $rESIDENCYMATCH;
    /**
     * @var OfficialRecordsCheckResult
     */
    protected $iDENTITYMATCH;
    /**
     * @return OfficialRecordsCheckResult
     */
    public function getRESIDENCYMATCH(): OfficialRecordsCheckResult
    {
        return $this->rESIDENCYMATCH;
    }
    /**
     * @param OfficialRecordsCheckResult $rESIDENCYMATCH
     *
     * @return self
     */
    public function setRESIDENCYMATCH(OfficialRecordsCheckResult $rESIDENCYMATCH): self
    {
        $this->initialized['rESIDENCYMATCH'] = true;
        $this->rESIDENCYMATCH = $rESIDENCYMATCH;
        return $this;
    }
    /**
     * @return OfficialRecordsCheckResult
     */
    public function getIDENTITYMATCH(): OfficialRecordsCheckResult
    {
        return $this->iDENTITYMATCH;
    }
    /**
     * @param OfficialRecordsCheckResult $iDENTITYMATCH
     *
     * @return self
     */
    public function setIDENTITYMATCH(OfficialRecordsCheckResult $iDENTITYMATCH): self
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