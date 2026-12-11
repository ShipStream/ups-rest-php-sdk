<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SubMilestone implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The sub-milestone category.
     *
     * @var string
     */
    public string $category;
    public function definedProperties(): array
    {
        return ['category' => 'category'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The sub-milestone category.
     *
     * @return string
     */
    public function getCategory(): string
    {
        return $this->category;
    }
    /**
     * The sub-milestone category.
     *
     * @param string $category
     *
     * @return self
     */
    public function setCategory(string $category): self
    {
        $this->category = $category;
        return $this;
    }
}