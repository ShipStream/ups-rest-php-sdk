<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class UploadRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains Paperless Document API upload request criteria components.
     *
     * @var UploadRequestRequest
     */
    public UploadRequestRequest $request;
    /**
     * The Shipper's UPS Account Number.  Your UPS Account Number must have 'Upload Forms Created Offline' enabled to use this webservice.
     *
     * @var string
     */
    public string $shipperNumber;
    /**
     * @var list<UploadRequestUserCreatedForm>
     */
    public array $userCreatedForm;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'shipperNumber' => 'ShipperNumber', 'userCreatedForm' => 'UserCreatedForm'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains Paperless Document API upload request criteria components.
     *
     * @return UploadRequestRequest
     */
    public function getRequest(): UploadRequestRequest
    {
        return $this->request;
    }
    /**
     * Contains Paperless Document API upload request criteria components.
     *
     * @param UploadRequestRequest $request
     *
     * @return self
     */
    public function setRequest(UploadRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * The Shipper's UPS Account Number.  Your UPS Account Number must have 'Upload Forms Created Offline' enabled to use this webservice.
     *
     * @return string
     */
    public function getShipperNumber(): string
    {
        return $this->shipperNumber;
    }
    /**
     * The Shipper's UPS Account Number.  Your UPS Account Number must have 'Upload Forms Created Offline' enabled to use this webservice.
     *
     * @param string $shipperNumber
     *
     * @return self
     */
    public function setShipperNumber(string $shipperNumber): self
    {
        $this->shipperNumber = $shipperNumber;
        return $this;
    }
    /**
     * @return list<UploadRequestUserCreatedForm>
     */
    public function getUserCreatedForm(): array
    {
        return $this->userCreatedForm;
    }
    /**
     * @param list<UploadRequestUserCreatedForm> $userCreatedForm
     *
     * @return self
     */
    public function setUserCreatedForm(array $userCreatedForm): self
    {
        $this->userCreatedForm = $userCreatedForm;
        return $this;
    }
}