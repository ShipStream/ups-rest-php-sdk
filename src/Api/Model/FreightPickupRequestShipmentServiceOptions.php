<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupRequestShipmentServiceOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * FreezableProtectionIndicator Container.
     *
     * @var string
     */
    public string $freezableProtectionIndicator;
    /**
     * Indicates there is limited access for pickups.
     *
     * @var string
     */
    public string $limitedAccessPickupIndicator;
    /**
     * Indicates there is limited access for deliveries.
     *
     * @var string
     */
    public string $limitedAccessDeliveryIndicator;
    /**
     * ExtremeLengthIndicator Container (greater than 15ft)
     *
     * @var string
     */
    public string $extremeLengthIndicator;
    public function definedProperties(): array
    {
        return ['freezableProtectionIndicator' => 'FreezableProtectionIndicator', 'limitedAccessPickupIndicator' => 'LimitedAccessPickupIndicator', 'limitedAccessDeliveryIndicator' => 'LimitedAccessDeliveryIndicator', 'extremeLengthIndicator' => 'ExtremeLengthIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * FreezableProtectionIndicator Container.
     *
     * @return string
     */
    public function getFreezableProtectionIndicator(): string
    {
        return $this->freezableProtectionIndicator;
    }
    /**
     * FreezableProtectionIndicator Container.
     *
     * @param string $freezableProtectionIndicator
     *
     * @return self
     */
    public function setFreezableProtectionIndicator(string $freezableProtectionIndicator): self
    {
        $this->freezableProtectionIndicator = $freezableProtectionIndicator;
        return $this;
    }
    /**
     * Indicates there is limited access for pickups.
     *
     * @return string
     */
    public function getLimitedAccessPickupIndicator(): string
    {
        return $this->limitedAccessPickupIndicator;
    }
    /**
     * Indicates there is limited access for pickups.
     *
     * @param string $limitedAccessPickupIndicator
     *
     * @return self
     */
    public function setLimitedAccessPickupIndicator(string $limitedAccessPickupIndicator): self
    {
        $this->limitedAccessPickupIndicator = $limitedAccessPickupIndicator;
        return $this;
    }
    /**
     * Indicates there is limited access for deliveries.
     *
     * @return string
     */
    public function getLimitedAccessDeliveryIndicator(): string
    {
        return $this->limitedAccessDeliveryIndicator;
    }
    /**
     * Indicates there is limited access for deliveries.
     *
     * @param string $limitedAccessDeliveryIndicator
     *
     * @return self
     */
    public function setLimitedAccessDeliveryIndicator(string $limitedAccessDeliveryIndicator): self
    {
        $this->limitedAccessDeliveryIndicator = $limitedAccessDeliveryIndicator;
        return $this;
    }
    /**
     * ExtremeLengthIndicator Container (greater than 15ft)
     *
     * @return string
     */
    public function getExtremeLengthIndicator(): string
    {
        return $this->extremeLengthIndicator;
    }
    /**
     * ExtremeLengthIndicator Container (greater than 15ft)
     *
     * @param string $extremeLengthIndicator
     *
     * @return self
     */
    public function setExtremeLengthIndicator(string $extremeLengthIndicator): self
    {
        $this->extremeLengthIndicator = $extremeLengthIndicator;
        return $this;
    }
}