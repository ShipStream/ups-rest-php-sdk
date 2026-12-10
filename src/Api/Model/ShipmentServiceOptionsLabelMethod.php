<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsLabelMethod implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Valid LabelMethod types are:
     * 01 = ImportControl Print and Mail
     * 02 = ImportControl One-Attempt
     * 03 = ImportControl Three-Attempt
     * 04 = ImportControl Electronic Label
     * 05 = ImportControl Print Label
     *
     * @var string
     */
    public string $code;
    /**
     * LabelMethod description.
     *
     * @var string
     */
    public string $description;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Valid LabelMethod types are:
     * 01 = ImportControl Print and Mail
     * 02 = ImportControl One-Attempt
     * 03 = ImportControl Three-Attempt
     * 04 = ImportControl Electronic Label
     * 05 = ImportControl Print Label
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Valid LabelMethod types are:
     * 01 = ImportControl Print and Mail
     * 02 = ImportControl One-Attempt
     * 03 = ImportControl Three-Attempt
     * 04 = ImportControl Electronic Label
     * 05 = ImportControl Print Label
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }
    /**
     * LabelMethod description.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * LabelMethod description.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }
}