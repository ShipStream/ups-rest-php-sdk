<?php

namespace ShipStream\Ups\Api\Exception;

class ProcessSubscriptionTypeForTrackingNumberForbiddenException extends ForbiddenException
{
    public function __construct(
        /**
         * @var \ShipStream\Ups\Api\Model\TrackSubsServiceErrorResponse
         */
        private readonly \ShipStream\Ups\Api\Model\TrackSubsServiceErrorResponse $trackSubsServiceErrorResponse,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Blocked Merchant');
    }
    public function getTrackSubsServiceErrorResponse(): \ShipStream\Ups\Api\Model\TrackSubsServiceErrorResponse
    {
        return $this->trackSubsServiceErrorResponse;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}