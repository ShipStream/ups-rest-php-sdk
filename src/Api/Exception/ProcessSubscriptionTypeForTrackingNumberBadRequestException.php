<?php

namespace ShipStream\Ups\Api\Exception;

class ProcessSubscriptionTypeForTrackingNumberBadRequestException extends BadRequestException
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
        parent::__construct('Invalid Request');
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