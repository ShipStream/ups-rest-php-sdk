<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AdditionalCommentsCommentType implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Comment code is 01 for AccessPoint LCO pickup time comment.
     *
     * @var string
     */
    public string $code;
    /**
     * Access point LCO pickup time comment
     *
     * @var string
     */
    public string $text;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'text' => 'Text'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Comment code is 01 for AccessPoint LCO pickup time comment.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Comment code is 01 for AccessPoint LCO pickup time comment.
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
     * Access point LCO pickup time comment
     *
     * @return string
     */
    public function getText(): string
    {
        return $this->text;
    }
    /**
     * Access point LCO pickup time comment
     *
     * @param string $text
     *
     * @return self
     */
    public function setText(string $text): self
    {
        $this->text = $text;
        return $this;
    }
}