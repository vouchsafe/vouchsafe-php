<?php

namespace Vouchsafe\OpenAPI\Exception;

class ListCoverageBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \Vouchsafe\OpenAPI\Model\ApiErrorResponse
         */
        private readonly \Vouchsafe\OpenAPI\Model\ApiErrorResponse $apiErrorResponse,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Invalid country or type');
    }
    public function getApiErrorResponse(): \Vouchsafe\OpenAPI\Model\ApiErrorResponse
    {
        return $this->apiErrorResponse;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}