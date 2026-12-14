<?php

namespace Vouchsafe\OpenAPI\Model;

class EvisaEvidenceItemApi
{
    /**
     * A submitted eVisa evidence.
     *
     * @var string
     */
    public string $step;
    /**
     * The overall outcome of the eVisa submission
     *
     * @var string
     */
    public string $outcome;
    /**
     * @var string
     */
    public string $evidenceType;
    /**
     * ISO 8601 timestamp for when this evidence attempt was started.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Files captured or uploaded for this evidence item.
     *
     * @var list<ArtefactApi>
     */
    public array $artefacts;
    /**
     * @var ImmigrationStatusDetailsApi|RightToWorkDetailsApi|RightToRentDetailsApi
     */
    public $extractedDetails;
    /**
     * @var EvisaValidationsApi
     */
    public EvisaValidationsApi $validations;
}