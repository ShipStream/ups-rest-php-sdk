<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class InternationalFormsContacts implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The forwarding agent is the company or person acting as agent in the trans-shipping of freight to the destination country or territory.  Applicable for EEI form only.
     *
     * @var ContactsForwardAgent
     */
    public ContactsForwardAgent $forwardAgent;
    /**
     * The ultimate consignee is the person or company who receives the goods for end-use or the person or company listed on the export license. This is the end-user of the goods.  Applicable for EEI form only.
     *
     * @var ContactsUltimateConsignee
     */
    public ContactsUltimateConsignee $ultimateConsignee;
    /**
     * The intermediate consignee is the person or company in the importing country or territory that makes final delivery to the ultimate consignee.  Applicable for EEI form only.
     *
     * @var ContactsIntermediateConsignee
     */
    public ContactsIntermediateConsignee $intermediateConsignee;
    /**
     * Information of the producer. The NAFTA Certificate of Origin must be completed, signed, and dated by the exporter.
     * When the Certificate is completed by the producer for use by the exporter, it must be completed, signed, and dated by the producer. The date must be the date the Certificate was completed and signed.  Applies to NAFTA CO.  Required for NAFTA CO forms.
     *
     * @var ContactsProducer
     */
    public ContactsProducer $producer;
    /**
     * SoldTo Container. The Sold To party's country code must be the same as the Ship To party's country code with the exception of Canada and satellite countries.  Applies to Invoice and NAFTA CO Forms. Required if Invoice or NAFTA CO (International Form) is requested.
     *
     * @var ContactsSoldTo
     */
    public ContactsSoldTo $soldTo;
    public function definedProperties(): array
    {
        return ['forwardAgent' => 'ForwardAgent', 'ultimateConsignee' => 'UltimateConsignee', 'intermediateConsignee' => 'IntermediateConsignee', 'producer' => 'Producer', 'soldTo' => 'SoldTo'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The forwarding agent is the company or person acting as agent in the trans-shipping of freight to the destination country or territory.  Applicable for EEI form only.
     *
     * @return ContactsForwardAgent
     */
    public function getForwardAgent(): ContactsForwardAgent
    {
        return $this->forwardAgent;
    }
    /**
     * The forwarding agent is the company or person acting as agent in the trans-shipping of freight to the destination country or territory.  Applicable for EEI form only.
     *
     * @param ContactsForwardAgent $forwardAgent
     *
     * @return self
     */
    public function setForwardAgent(ContactsForwardAgent $forwardAgent): self
    {
        $this->forwardAgent = $forwardAgent;
        return $this;
    }
    /**
     * The ultimate consignee is the person or company who receives the goods for end-use or the person or company listed on the export license. This is the end-user of the goods.  Applicable for EEI form only.
     *
     * @return ContactsUltimateConsignee
     */
    public function getUltimateConsignee(): ContactsUltimateConsignee
    {
        return $this->ultimateConsignee;
    }
    /**
     * The ultimate consignee is the person or company who receives the goods for end-use or the person or company listed on the export license. This is the end-user of the goods.  Applicable for EEI form only.
     *
     * @param ContactsUltimateConsignee $ultimateConsignee
     *
     * @return self
     */
    public function setUltimateConsignee(ContactsUltimateConsignee $ultimateConsignee): self
    {
        $this->ultimateConsignee = $ultimateConsignee;
        return $this;
    }
    /**
     * The intermediate consignee is the person or company in the importing country or territory that makes final delivery to the ultimate consignee.  Applicable for EEI form only.
     *
     * @return ContactsIntermediateConsignee
     */
    public function getIntermediateConsignee(): ContactsIntermediateConsignee
    {
        return $this->intermediateConsignee;
    }
    /**
     * The intermediate consignee is the person or company in the importing country or territory that makes final delivery to the ultimate consignee.  Applicable for EEI form only.
     *
     * @param ContactsIntermediateConsignee $intermediateConsignee
     *
     * @return self
     */
    public function setIntermediateConsignee(ContactsIntermediateConsignee $intermediateConsignee): self
    {
        $this->intermediateConsignee = $intermediateConsignee;
        return $this;
    }
    /**
     * Information of the producer. The NAFTA Certificate of Origin must be completed, signed, and dated by the exporter.
     * When the Certificate is completed by the producer for use by the exporter, it must be completed, signed, and dated by the producer. The date must be the date the Certificate was completed and signed.  Applies to NAFTA CO.  Required for NAFTA CO forms.
     *
     * @return ContactsProducer
     */
    public function getProducer(): ContactsProducer
    {
        return $this->producer;
    }
    /**
     * Information of the producer. The NAFTA Certificate of Origin must be completed, signed, and dated by the exporter.
     * When the Certificate is completed by the producer for use by the exporter, it must be completed, signed, and dated by the producer. The date must be the date the Certificate was completed and signed.  Applies to NAFTA CO.  Required for NAFTA CO forms.
     *
     * @param ContactsProducer $producer
     *
     * @return self
     */
    public function setProducer(ContactsProducer $producer): self
    {
        $this->producer = $producer;
        return $this;
    }
    /**
     * SoldTo Container. The Sold To party's country code must be the same as the Ship To party's country code with the exception of Canada and satellite countries.  Applies to Invoice and NAFTA CO Forms. Required if Invoice or NAFTA CO (International Form) is requested.
     *
     * @return ContactsSoldTo
     */
    public function getSoldTo(): ContactsSoldTo
    {
        return $this->soldTo;
    }
    /**
     * SoldTo Container. The Sold To party's country code must be the same as the Ship To party's country code with the exception of Canada and satellite countries.  Applies to Invoice and NAFTA CO Forms. Required if Invoice or NAFTA CO (International Form) is requested.
     *
     * @param ContactsSoldTo $soldTo
     *
     * @return self
     */
    public function setSoldTo(ContactsSoldTo $soldTo): self
    {
        $this->soldTo = $soldTo;
        return $this;
    }
}