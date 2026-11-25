<?php

namespace Vouchsafe\OpenAPI\V2\Model;

use Vouchsafe\OpenAPI\V2\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\V2\Runtime\AdditionalPropertiesInterface;
class Risk2AdverseMediaArticle implements AdditionalPropertiesInterface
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
     * Why the article was given its level
     *
     * @var string
     */
    protected $reason;
    /**
     * `FAIL` when the article accuses the person of wrongdoing that signals fraud, `REVIEW` when a person needs to check it, otherwise `PASS`
     *
     * @var string
     */
    protected $level;
    /**
     * Short excerpt from the article
     *
     * @var string
     */
    protected $snippet;
    /**
     * Publication date as an ISO 8601 timestamp, or null if the date could not be determined
     *
     * @var string|null
     */
    protected $publishedAt;
    /**
     * Name of the publication
     *
     * @var string
     */
    protected $source;
    /**
     * URL to the original article
     *
     * @var string
     */
    protected $link;
    /**
     * Headline of the news article
     *
     * @var string
     */
    protected $title;
    /**
     * Why the article was given its level
     *
     * @return string
     */
    public function getReason(): string
    {
        return $this->reason;
    }
    /**
     * Why the article was given its level
     *
     * @param string $reason
     *
     * @return self
     */
    public function setReason(string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
    /**
     * `FAIL` when the article accuses the person of wrongdoing that signals fraud, `REVIEW` when a person needs to check it, otherwise `PASS`
     *
     * @return string
     */
    public function getLevel(): string
    {
        return $this->level;
    }
    /**
     * `FAIL` when the article accuses the person of wrongdoing that signals fraud, `REVIEW` when a person needs to check it, otherwise `PASS`
     *
     * @param string $level
     *
     * @return self
     */
    public function setLevel(string $level): self
    {
        $this->initialized['level'] = true;
        $this->level = $level;
        return $this;
    }
    /**
     * Short excerpt from the article
     *
     * @return string
     */
    public function getSnippet(): string
    {
        return $this->snippet;
    }
    /**
     * Short excerpt from the article
     *
     * @param string $snippet
     *
     * @return self
     */
    public function setSnippet(string $snippet): self
    {
        $this->initialized['snippet'] = true;
        $this->snippet = $snippet;
        return $this;
    }
    /**
     * Publication date as an ISO 8601 timestamp, or null if the date could not be determined
     *
     * @return string|null
     */
    public function getPublishedAt(): ?string
    {
        return $this->publishedAt;
    }
    /**
     * Publication date as an ISO 8601 timestamp, or null if the date could not be determined
     *
     * @param string|null $publishedAt
     *
     * @return self
     */
    public function setPublishedAt(?string $publishedAt): self
    {
        $this->initialized['publishedAt'] = true;
        $this->publishedAt = $publishedAt;
        return $this;
    }
    /**
     * Name of the publication
     *
     * @return string
     */
    public function getSource(): string
    {
        return $this->source;
    }
    /**
     * Name of the publication
     *
     * @param string $source
     *
     * @return self
     */
    public function setSource(string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
    /**
     * URL to the original article
     *
     * @return string
     */
    public function getLink(): string
    {
        return $this->link;
    }
    /**
     * URL to the original article
     *
     * @param string $link
     *
     * @return self
     */
    public function setLink(string $link): self
    {
        $this->initialized['link'] = true;
        $this->link = $link;
        return $this;
    }
    /**
     * Headline of the news article
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }
    /**
     * Headline of the news article
     *
     * @param string $title
     *
     * @return self
     */
    public function setTitle(string $title): self
    {
        $this->initialized['title'] = true;
        $this->title = $title;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['reason' => ['reason', 'getReason', 'setReason'], 'level' => ['level', 'getLevel', 'setLevel'], 'snippet' => ['snippet', 'getSnippet', 'setSnippet'], 'publishedAt' => ['published_at', 'getPublishedAt', 'setPublishedAt'], 'source' => ['source', 'getSource', 'setSource'], 'link' => ['link', 'getLink', 'setLink'], 'title' => ['title', 'getTitle', 'setTitle']];
    }
}