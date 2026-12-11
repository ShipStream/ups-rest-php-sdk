<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class TrackSubsServiceResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * List of tracking numbers with successful subscription created.
     *
     * @var list<string>
     */
    public array $validTrackingNumbers;
    /**
     * List of tracking numbers associated with errors preventing subscription creation.
     *
     * @var list<string>
     */
    public array $invalidTrackingNumbers;
    public function definedProperties(): array
    {
        return ['validTrackingNumbers' => 'validTrackingNumbers', 'invalidTrackingNumbers' => 'invalidTrackingNumbers'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * List of tracking numbers with successful subscription created.
     *
     * @return list<string>
     */
    public function getValidTrackingNumbers(): array
    {
        return $this->validTrackingNumbers;
    }
    /**
     * List of tracking numbers with successful subscription created.
     *
     * @param list<string> $validTrackingNumbers
     *
     * @return self
     */
    public function setValidTrackingNumbers(array $validTrackingNumbers): self
    {
        $this->validTrackingNumbers = $validTrackingNumbers;
        return $this;
    }
    /**
     * List of tracking numbers associated with errors preventing subscription creation.
     *
     * @return list<string>
     */
    public function getInvalidTrackingNumbers(): array
    {
        return $this->invalidTrackingNumbers;
    }
    /**
     * List of tracking numbers associated with errors preventing subscription creation.
     *
     * @param list<string> $invalidTrackingNumbers
     *
     * @return self
     */
    public function setInvalidTrackingNumbers(array $invalidTrackingNumbers): self
    {
        $this->invalidTrackingNumbers = $invalidTrackingNumbers;
        return $this;
    }
}