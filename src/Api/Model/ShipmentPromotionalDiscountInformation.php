<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentPromotionalDiscountInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Promotion Code. A discount that is applied to the user.  Required if PromotionalDiscountInformation container is present.
     *
     * @var string
     */
    public string $promoCode;
    /**
     * Promotion Alias code  Required if PromotionalDiscountInformation container is present.
     *
     * @var string
     */
    public string $promoAliasCode;
    public function definedProperties(): array
    {
        return ['promoCode' => 'PromoCode', 'promoAliasCode' => 'PromoAliasCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Promotion Code. A discount that is applied to the user.  Required if PromotionalDiscountInformation container is present.
     *
     * @return string
     */
    public function getPromoCode(): string
    {
        return $this->promoCode;
    }
    /**
     * Promotion Code. A discount that is applied to the user.  Required if PromotionalDiscountInformation container is present.
     *
     * @param string $promoCode
     *
     * @return self
     */
    public function setPromoCode(string $promoCode): self
    {
        $this->promoCode = $promoCode;
        return $this;
    }
    /**
     * Promotion Alias code  Required if PromotionalDiscountInformation container is present.
     *
     * @return string
     */
    public function getPromoAliasCode(): string
    {
        return $this->promoAliasCode;
    }
    /**
     * Promotion Alias code  Required if PromotionalDiscountInformation container is present.
     *
     * @param string $promoAliasCode
     *
     * @return self
     */
    public function setPromoAliasCode(string $promoAliasCode): self
    {
        $this->promoAliasCode = $promoAliasCode;
        return $this;
    }
}