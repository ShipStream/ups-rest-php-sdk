<?php

namespace ShipStream\Ups\Api\Exception;

class PickupGetServiceCenterFacilitiesUnauthorizedException extends UnauthorizedException
{
    public function __construct(
        /**
         * @var \ShipStream\Ups\Api\Model\ErrorResponse
         */
        private readonly \ShipStream\Ups\Api\Model\ErrorResponse $errorResponse,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Unauthorized Request');
    }
    public function getErrorResponse(): \ShipStream\Ups\Api\Model\ErrorResponse
    {
        return $this->errorResponse;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}