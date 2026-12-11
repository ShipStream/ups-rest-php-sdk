<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class UPSPremierHandlingInstructions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Handling Instruction for UPS Premier package.  Please refer Apendix UPS Premier Handling Instructions.
     *
     * @var string
     */
    public string $instruction;
    public function definedProperties(): array
    {
        return ['instruction' => 'Instruction'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Handling Instruction for UPS Premier package.  Please refer Apendix UPS Premier Handling Instructions.
     *
     * @return string
     */
    public function getInstruction(): string
    {
        return $this->instruction;
    }
    /**
     * Handling Instruction for UPS Premier package.  Please refer Apendix UPS Premier Handling Instructions.
     *
     * @param string $instruction
     *
     * @return self
     */
    public function setInstruction(string $instruction): self
    {
        $this->instruction = $instruction;
        return $this;
    }
}