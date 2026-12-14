<?php

namespace Vouchsafe\OpenAPI\Exception;

class RequestVerificationUnprocessableEntityException extends UnprocessableEntityException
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
        parent::__construct('Unprocessable entity - the user is blocked');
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