<?php

namespace Vouchsafe\OpenAPI\V2\Model;

use Vouchsafe\OpenAPI\V2\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\V2\Runtime\AdditionalPropertiesInterface;
class Risk2AdverseMediaReport implements AdditionalPropertiesInterface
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
     * Every article the search found
     *
     * @var list<Risk2AdverseMediaArticle>
     */
    protected $articles;
    /**
     * The screening outcome, or `NOT_PERFORMED` when the search couldn't run
     *
     * @var string
     */
    protected $state;
    /**
     * Every article the search found
     *
     * @return list<Risk2AdverseMediaArticle>
     */
    public function getArticles(): array
    {
        return $this->articles;
    }
    /**
     * Every article the search found
     *
     * @param list<Risk2AdverseMediaArticle> $articles
     *
     * @return self
     */
    public function setArticles(array $articles): self
    {
        $this->initialized['articles'] = true;
        $this->articles = $articles;
        return $this;
    }
    /**
     * The screening outcome, or `NOT_PERFORMED` when the search couldn't run
     *
     * @return string
     */
    public function getState(): string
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
    public function setState(string $state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['articles' => ['articles', 'getArticles', 'setArticles'], 'state' => ['state', 'getState', 'setState']];
    }
}