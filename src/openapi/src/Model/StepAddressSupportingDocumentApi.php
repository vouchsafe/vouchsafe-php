<?php

namespace Vouchsafe\OpenAPI\Model;

class StepAddressSupportingDocumentApi
{
    /**
     * Proof of address.
     *
     * @var string
     */
    public string $step;
    /**
     * Overall outcome of the address verification.
     *
     * @var string
     */
    public string $outcome;
    /**
     * When the user provided this evidence, in ISO 8601 format.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * How the user proved their address.
     *
     * @var string
     */
    public string $method;
    /**
     * @var string
     */
    public string $evidenceType;
    /**
     * The files collected, such as document images. Download each one using its `key`.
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