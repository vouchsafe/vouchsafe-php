<?php

namespace Vouchsafe\OpenAPI\Model;

class ReviewUserCheckApi
{
    /**
     * A referee vouch of the user’s claims (in progress or confirmed).
     *
     * @var string
     */
    public string $step;
    /**
     * @var string
     */
    public string $outcome;
    /**
     * Rejection reason supplied by the referee. Only present in v2 verifications.
     *
     * @var string
     */
    public string $reason;
    /**
     * Claims being verified by the referee.
     * All claims "pass" when they accept and proceed, or "fail" when they reject.
     * Otherwise undefined while they have not made a choice yet.
     *
     * @var ReviewUserCheckApiValidations
     */
    public ReviewUserCheckApiValidations $validations;
}