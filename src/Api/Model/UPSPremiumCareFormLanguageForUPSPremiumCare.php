<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class UPSPremiumCareFormLanguageForUPSPremiumCare implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Languages for UPS Premium Care Form. Two languages are required for UPS Premium Care Form.   Valid values:
     * eng = US English
     * fra = Canadian French
     *
     * @var list<string>
     */
    public array $language;
    public function definedProperties(): array
    {
        return ['language' => 'Language'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Languages for UPS Premium Care Form. Two languages are required for UPS Premium Care Form.   Valid values:
     * eng = US English
     * fra = Canadian French
     *
     * @return list<string>
     */
    public function getLanguage(): array
    {
        return $this->language;
    }
    /**
     * Languages for UPS Premium Care Form. Two languages are required for UPS Premium Care Form.   Valid values:
     * eng = US English
     * fra = Canadian French
     *
     * @param list<string> $language
     *
     * @return self
     */
    public function setLanguage(array $language): self
    {
        $this->language = $language;
        return $this;
    }
}