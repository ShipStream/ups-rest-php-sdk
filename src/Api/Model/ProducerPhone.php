<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ProducerPhone implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The locations phone number of the Producer. Applies to NAFTA CO.
     *
     * @var string
     */
    public string $number;
    /**
     * The locations phone extension of the Producer. Applies to NAFTA CO.
     *
     * @var string
     */
    public string $extension;
    public function definedProperties(): array
    {
        return ['number' => 'Number', 'extension' => 'Extension'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The locations phone number of the Producer. Applies to NAFTA CO.
     *
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }
    /**
     * The locations phone number of the Producer. Applies to NAFTA CO.
     *
     * @param string $number
     *
     * @return self
     */
    public function setNumber(string $number): self
    {
        $this->number = $number;
        return $this;
    }
    /**
     * The locations phone extension of the Producer. Applies to NAFTA CO.
     *
     * @return string
     */
    public function getExtension(): string
    {
        return $this->extension;
    }
    /**
     * The locations phone extension of the Producer. Applies to NAFTA CO.
     *
     * @param string $extension
     *
     * @return self
     */
    public function setExtension(string $extension): self
    {
        $this->extension = $extension;
        return $this;
    }
}