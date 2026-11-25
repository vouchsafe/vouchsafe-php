<?php

namespace Vouchsafe\OpenAPI\V2\Model;

class AdverseMediaRiskReport
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * The screening outcome, or `NOT_PERFORMED` when the search couldn't run
     *
     * @var string
     */
    protected $state;
    /**
     * Every article the search found
     *
     * @var list<AdverseMediaRiskArticle>
     */
    protected $articles;
    /**
     * The screening outcome, or `NOT_PERFORMED` when the search couldn't run
     *
     * @return string
     */
    public function getState()
    {
        return $this->state;
    }
    /**
     * The screening outcome, or `NOT_PERFORMED` when the search couldn't run
     *
     * @param string $state
     *
     * @return self
     */
    public function setState($state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    /**
     * Every article the search found
     *
     * @return list<AdverseMediaRiskArticle>
     */
    public function getArticles(): array
    {
        return $this->articles;
    }
    /**
     * Every article the search found
     *
     * @param list<AdverseMediaRiskArticle> $articles
     *
     * @return self
     */
    public function setArticles(array $articles): self
    {
        $this->initialized['articles'] = true;
        $this->articles = $articles;
        return $this;
    }
}