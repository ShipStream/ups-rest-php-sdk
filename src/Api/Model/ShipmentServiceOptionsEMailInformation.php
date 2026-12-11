<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsEMailInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<EMailInformationEMailType>
     */
    public array $eMailType;
    /**
     * Email Container.
     *
     * @var EMailInformationEMail
     */
    public EMailInformationEMail $eMail;
    public function definedProperties(): array
    {
        return ['eMailType' => 'EMailType', 'eMail' => 'EMail'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<EMailInformationEMailType>
     */
    public function getEMailType(): array
    {
        return $this->eMailType;
    }
    /**
     * @param list<EMailInformationEMailType> $eMailType
     *
     * @return self
     */
    public function setEMailType(array $eMailType): self
    {
        $this->eMailType = $eMailType;
        return $this;
    }
    /**
     * Email Container.
     *
     * @return EMailInformationEMail
     */
    public function getEMail(): EMailInformationEMail
    {
        return $this->eMail;
    }
    /**
     * Email Container.
     *
     * @param EMailInformationEMail $eMail
     *
     * @return self
     */
    public function setEMail(EMailInformationEMail $eMail): self
    {
        $this->eMail = $eMail;
        return $this;
    }
}