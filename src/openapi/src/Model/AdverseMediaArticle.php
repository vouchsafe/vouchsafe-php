<?php

namespace Vouchsafe\OpenAPI\Model;

class AdverseMediaArticle
{
    /**
     * Headline of the news article
     *
     * @var string
     */
    public string $title;
    /**
     * URL to the original article
     *
     * @var string
     */
    public string $link;
    /**
     * Name of the publication
     *
     * @var string
     */
    public string $source;
    /**
     * Publication date as an ISO 8601 timestamp, or null if the date could not be determined
     *
     * @var string|null
     */
    public ?string $publishedAt;
    /**
     * Short excerpt from the article
     *
     * @var string
     */
    public string $snippet;
    /**
     * Score (0–100) assigned by the screening model.
     * Higher scores indicate more serious adverse content.
     *
     * @var float
     */
    public float $score;
}