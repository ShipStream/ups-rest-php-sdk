<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VoidShipmentResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Container.
     *
     * @var VoidShipmentResponseResponse
     */
    public VoidShipmentResponseResponse $response;
    /**
     * Container for the Summary Result
     *
     * @var VoidShipmentResponseSummaryResult
     */
    public VoidShipmentResponseSummaryResult $summaryResult;
    /**
     * Contains the Package Level Results.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<VoidShipmentResponsePackageLevelResult>
     */
    public array $packageLevelResult;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'summaryResult' => 'SummaryResult', 'packageLevelResult' => 'PackageLevelResult'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Container.
     *
     * @return VoidShipmentResponseResponse
     */
    public function getResponse(): VoidShipmentResponseResponse
    {
        return $this->response;
    }
    /**
     * Response Container.
     *
     * @param VoidShipmentResponseResponse $response
     *
     * @return self
     */
    public function setResponse(VoidShipmentResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * Container for the Summary Result
     *
     * @return VoidShipmentResponseSummaryResult
     */
    public function getSummaryResult(): VoidShipmentResponseSummaryResult
    {
        return $this->summaryResult;
    }
    /**
     * Container for the Summary Result
     *
     * @param VoidShipmentResponseSummaryResult $summaryResult
     *
     * @return self
     */
    public function setSummaryResult(VoidShipmentResponseSummaryResult $summaryResult): self
    {
        $this->summaryResult = $summaryResult;
        return $this;
    }
    /**
     * Contains the Package Level Results.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<VoidShipmentResponsePackageLevelResult>
     */
    public function getPackageLevelResult(): array
    {
        return $this->packageLevelResult;
    }
    /**
     * Contains the Package Level Results.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<VoidShipmentResponsePackageLevelResult> $packageLevelResult
     *
     * @return self
     */
    public function setPackageLevelResult(array $packageLevelResult): self
    {
        $this->packageLevelResult = $packageLevelResult;
        return $this;
    }
}