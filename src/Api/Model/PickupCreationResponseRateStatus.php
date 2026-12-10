<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCreationResponseRateStatus implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The rating status.
     * - 01 = Rate available
     * - 02 = Rate not available
     * - 03 = Rate not apply
     * - 04 = Rate not requested
     * 
     * - If 01 is returned, then OnCallPickupRateResult will also be returned with rate details.
     * - If 02 is returned, then OnCallPickupRateResult will not be returned.
     * - If 03 is returned, then OnCallPickupRateResult will not be returned. The rate option is not appliable to this return pickup. The requester will not be charged.
     * - If 04 is returned, then OnCallPickupRateResult will not be returned. The requester did not ask for rating this on-callpickup.
     *
     * @var string
     */
    public string $code;
    /**
     * The matching description of rating status code (see above).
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
     * The rating status.
     * - 01 = Rate available
     * - 02 = Rate not available
     * - 03 = Rate not apply
     * - 04 = Rate not requested
     *
     * - If 01 is returned, then OnCallPickupRateResult will also be returned with rate details.
     * - If 02 is returned, then OnCallPickupRateResult will not be returned.
     * - If 03 is returned, then OnCallPickupRateResult will not be returned. The rate option is not appliable to this return pickup. The requester will not be charged.
     * - If 04 is returned, then OnCallPickupRateResult will not be returned. The requester did not ask for rating this on-callpickup.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The rating status.
     * - 01 = Rate available
     * - 02 = Rate not available
     * - 03 = Rate not apply
     * - 04 = Rate not requested
     *
     * - If 01 is returned, then OnCallPickupRateResult will also be returned with rate details.
     * - If 02 is returned, then OnCallPickupRateResult will not be returned.
     * - If 03 is returned, then OnCallPickupRateResult will not be returned. The rate option is not appliable to this return pickup. The requester will not be charged.
     * - If 04 is returned, then OnCallPickupRateResult will not be returned. The requester did not ask for rating this on-callpickup.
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
     * The matching description of rating status code (see above).
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * The matching description of rating status code (see above).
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