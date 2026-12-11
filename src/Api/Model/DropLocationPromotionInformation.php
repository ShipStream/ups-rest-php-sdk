<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationPromotionInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Locale (language/ dialect) for the promotion code.
     *
     * @var string
     */
    public string $locale;
    /**
     * Promotion text for the given location.
     *
     * @var string
     */
    public string $promotion;
    public function definedProperties(): array
    {
        return ['locale' => 'Locale', 'promotion' => 'Promotion'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Locale (language/ dialect) for the promotion code.
     *
     * @return string
     */
    public function getLocale(): string
    {
        return $this->locale;
    }
    /**
     * Locale (language/ dialect) for the promotion code.
     *
     * @param string $locale
     *
     * @return self
     */
    public function setLocale(string $locale): self
    {
        $this->locale = $locale;
        return $this;
    }
    /**
     * Promotion text for the given location.
     *
     * @return string
     */
    public function getPromotion(): string
    {
        return $this->promotion;
    }
    /**
     * Promotion text for the given location.
     *
     * @param string $promotion
     *
     * @return self
     */
    public function setPromotion(string $promotion): self
    {
        $this->promotion = $promotion;
        return $this;
    }
}