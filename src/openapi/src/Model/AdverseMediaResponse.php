<?php

namespace Vouchsafe\OpenAPI\Model;

class AdverseMediaResponse
{
    /**
     * Whether the check passed or failed
     *
     * @var string
     */
    public string $status;
    /**
     * The threshold used for this check
     *
     * @var float
     */
    public float $threshold;
    /**
     * Articles that scored at or above the threshold
     *
     * @var list<AdverseMediaArticle>
     */
    public array $strongMatches;
    /**
     * All articles found, including weak matches, for audit purposes
     *
     * @var list<AdverseMediaArticle>
     */
    public array $allResults;
}