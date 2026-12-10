<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateRequestAlternateRateOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code for the alternate rate type requested.
     * Valid values:
     * 1 = LTL only
     * 2 = GFP only
     * 3 = GFP and LTL
     *
     * @var string
     */
    public string $code;
    /**
     * Description of the alternate rate type requested above.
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
     * Code for the alternate rate type requested.
     * Valid values:
     * 1 = LTL only
     * 2 = GFP only
     * 3 = GFP and LTL
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code for the alternate rate type requested.
     * Valid values:
     * 1 = LTL only
     * 2 = GFP only
     * 3 = GFP and LTL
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
     * Description of the alternate rate type requested above.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the alternate rate type requested above.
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