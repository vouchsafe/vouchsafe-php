<?php

namespace Vouchsafe\OpenAPI\V2\Model;

class ListRisk2Response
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
     * @var string
     */
    protected $object;
    /**
     * Risk checks, newest first.
     *
     * @var list<GetRisk2Response>
     */
    protected $data;
    /**
     * Whether more checks follow. Pass the last check's `id` as `starting_after` to fetch them.
     *
     * @var bool
     */
    protected $hasMore;
    /**
     * @return string
     */
    public function getObject(): string
    {
        return $this->object;
    }
    /**
     * @param string $object
     *
     * @return self
     */
    public function setObject(string $object): self
    {
        $this->initialized['object'] = true;
        $this->object = $object;
        return $this;
    }
    /**
     * Risk checks, newest first.
     *
     * @return list<GetRisk2Response>
     */
    public function getData(): array
    {
        return $this->data;
    }
    /**
     * Risk checks, newest first.
     *
     * @param list<GetRisk2Response> $data
     *
     * @return self
     */
    public function setData(array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * Whether more checks follow. Pass the last check's `id` as `starting_after` to fetch them.
     *
     * @return bool
     */
    public function getHasMore(): bool
    {
        return $this->hasMore;
    }
    /**
     * Whether more checks follow. Pass the last check's `id` as `starting_after` to fetch them.
     *
     * @param bool $hasMore
     *
     * @return self
     */
    public function setHasMore(bool $hasMore): self
    {
        $this->initialized['hasMore'] = true;
        $this->hasMore = $hasMore;
        return $this;
    }
}