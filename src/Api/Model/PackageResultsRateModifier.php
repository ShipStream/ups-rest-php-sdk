<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageResultsRateModifier implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Rate Modifier Type. Example: "ORM". Applies only if SubVersion is 2205 or greater.
     *
     * @var string
     */
    public string $modifierType;
    /**
     * Rate Modifier Description. Example: "Origin Modifier". Applies only if SubVersion is 2205 or greater.
     *
     * @var string
     */
    public string $modifierDesc;
    /**
     * Amount. Example: "-1.00","0.25". It contains positive or negative values. Applies only if SubVersion is 2205 or greater.
     *
     * @var string
     */
    public string $amount;
    public function definedProperties(): array
    {
        return ['modifierType' => 'ModifierType', 'modifierDesc' => 'ModifierDesc', 'amount' => 'Amount'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Rate Modifier Type. Example: "ORM". Applies only if SubVersion is 2205 or greater.
     *
     * @return string
     */
    public function getModifierType(): string
    {
        return $this->modifierType;
    }
    /**
     * Rate Modifier Type. Example: "ORM". Applies only if SubVersion is 2205 or greater.
     *
     * @param string $modifierType
     *
     * @return self
     */
    public function setModifierType(string $modifierType): self
    {
        $this->modifierType = $modifierType;
        return $this;
    }
    /**
     * Rate Modifier Description. Example: "Origin Modifier". Applies only if SubVersion is 2205 or greater.
     *
     * @return string
     */
    public function getModifierDesc(): string
    {
        return $this->modifierDesc;
    }
    /**
     * Rate Modifier Description. Example: "Origin Modifier". Applies only if SubVersion is 2205 or greater.
     *
     * @param string $modifierDesc
     *
     * @return self
     */
    public function setModifierDesc(string $modifierDesc): self
    {
        $this->modifierDesc = $modifierDesc;
        return $this;
    }
    /**
     * Amount. Example: "-1.00","0.25". It contains positive or negative values. Applies only if SubVersion is 2205 or greater.
     *
     * @return string
     */
    public function getAmount(): string
    {
        return $this->amount;
    }
    /**
     * Amount. Example: "-1.00","0.25". It contains positive or negative values. Applies only if SubVersion is 2205 or greater.
     *
     * @param string $amount
     *
     * @return self
     */
    public function setAmount(string $amount): self
    {
        $this->amount = $amount;
        return $this;
    }
}