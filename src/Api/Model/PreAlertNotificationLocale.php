<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PreAlertNotificationLocale implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Refer to Language/Dialect Combinations in the Appendix for valid pairs.
     *
     * @var string
     */
    public string $language;
    /**
     * Refer to Language/Dialect Combinations in the Appendix for valid pairs.
     *
     * @var string
     */
    public string $dialect;
    public function definedProperties(): array
    {
        return ['language' => 'Language', 'dialect' => 'Dialect'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Refer to Language/Dialect Combinations in the Appendix for valid pairs.
     *
     * @return string
     */
    public function getLanguage(): string
    {
        return $this->language;
    }
    /**
     * Refer to Language/Dialect Combinations in the Appendix for valid pairs.
     *
     * @param string $language
     *
     * @return self
     */
    public function setLanguage(string $language): self
    {
        $this->language = $language;
        return $this;
    }
    /**
     * Refer to Language/Dialect Combinations in the Appendix for valid pairs.
     *
     * @return string
     */
    public function getDialect(): string
    {
        return $this->dialect;
    }
    /**
     * Refer to Language/Dialect Combinations in the Appendix for valid pairs.
     *
     * @param string $dialect
     *
     * @return self
     */
    public function setDialect(string $dialect): self
    {
        $this->dialect = $dialect;
        return $this;
    }
}