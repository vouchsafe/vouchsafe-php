<?php

namespace Vouchsafe\OpenAPI\Exception;

class RequestVerificationForbiddenException extends ForbiddenException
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
        parent::__construct('Your trial has expired. Please upgrade to a paid plan to continue using Vouchsafe.');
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