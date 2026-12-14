<?php

namespace Vouchsafe\OpenAPI\Model;

class VideoSelfieCheckApi
{
    /**
     * A video selfie submission (in progress or submitted).
     *
     * @var string
     */
    public string $step;
    /**
     * @var string
     */
    public string $outcome;
    /**
     * Total number of video selfie attempts.
     *
     * @var float
     */
    public float $totalAttempts;
    /**
     * Files captured or uploaded for this evidence item.
     *
     * @var list<ArtefactApi>
     */
    public array $artefacts;
    /**
     * Validations performed on the video selfie and their results.
     *
     * @var VideoSelfieCheckApiValidations
     */
    public VideoSelfieCheckApiValidations $validations;
}