<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupGetPoliticalDivision1ListResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Container.
     *
     * @var PickupGetPoliticalDivision1ListResponseResponse
     */
    public PickupGetPoliticalDivision1ListResponseResponse $response;
    /**
     * The Political Division 1/State Field.
     *
     * @var list<string>
     */
    public array $politicalDivision1;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'politicalDivision1' => 'PoliticalDivision1'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Container.
     *
     * @return PickupGetPoliticalDivision1ListResponseResponse
     */
    public function getResponse(): PickupGetPoliticalDivision1ListResponseResponse
    {
        return $this->response;
    }
    /**
     * Response Container.
     *
     * @param PickupGetPoliticalDivision1ListResponseResponse $response
     *
     * @return self
     */
    public function setResponse(PickupGetPoliticalDivision1ListResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * The Political Division 1/State Field.
     *
     * @return list<string>
     */
    public function getPoliticalDivision1(): array
    {
        return $this->politicalDivision1;
    }
    /**
     * The Political Division 1/State Field.
     *
     * @param list<string> $politicalDivision1
     *
     * @return self
     */
    public function setPoliticalDivision1(array $politicalDivision1): self
    {
        $this->politicalDivision1 = $politicalDivision1;
        return $this;
    }
}