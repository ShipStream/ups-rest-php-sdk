<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VoidResponseTransactionReference implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The CustomerContext Information which will be echoed during response.
     *
     * @var string
     */
    public string $customerContext;
    public function definedProperties(): array
    {
        return ['customerContext' => 'CustomerContext'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The CustomerContext Information which will be echoed during response.
     *
     * @return string
     */
    public function getCustomerContext(): string
    {
        return $this->customerContext;
    }
    /**
     * The CustomerContext Information which will be echoed during response.
     *
     * @param string $customerContext
     *
     * @return self
     */
    public function setCustomerContext(string $customerContext): self
    {
        $this->customerContext = $customerContext;
        return $this;
    }
}