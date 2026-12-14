<?php

namespace Vouchsafe\OpenAPI\Model;

class SupportingDocumentEvidenceItemApi
{
    /**
     * A submitted supporting document evidence.
     * Note: If the verification flow requires multiple documents,
     * each submission is returned as its own evidence item in the checks array.
     *
     * @var string
     */
    public string $step;
    /**
     * The overall outcome of the document submission.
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
     * @var SupportingDocumentDetailsApi
     */
    public SupportingDocumentDetailsApi $extractedDetails;
    /**
     * @var SupportingDocumentValidationsApi
     */
    public SupportingDocumentValidationsApi $validations;
}