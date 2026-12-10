<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class TimeInTransitServiceSummary implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for the the UPS service selected for a shipment.
     *
     * @var ServiceSummaryService
     */
    public ServiceSummaryService $service;
    /**
     * Empty Tag. Indicates whether the service will be guaranteed or not.  Required for International Requests.
     *
     * @var string
     */
    public string $guaranteedIndicator;
    /**
     * The Disclaimer is provided based upon the origin and destination country or territory codes provided in the request document. The disclaimer is returned as a conditional statement to the validity of the service being guaranteed. The possible disclaimers that can be returned are available in the Service Guaranteed Disclaimers table.
     *
     * @var string
     */
    public string $disclaimer;
    /**
     * Container for the Time-In-Transit arrival information by service
     *
     * @var ServiceSummaryEstimatedArrival
     */
    public ServiceSummaryEstimatedArrival $estimatedArrival;
    /**
     * Saturday delivery information for a service. Values are1 - Saturday Delivery Available with additional charges 0 - Saturday Delivery not available or no additional charge, please check Delivery Date to confirm if the Delivery will be SaturdayPlease see Saturday Delivery business rules section for more information.
     *
     * @var string
     */
    public string $saturdayDelivery;
    /**
     * Saturday delivery disclaimer message.
     *
     * @var string
     */
    public string $saturdayDeliveryDisclaimer;
    /**
     * Sunday delivery information for a service. Values are1 - Sunday Delivery Available with additional charges 0 - Sunday Delivery not available or no additional charge, please check Delivery Date to confirm if the Delivery will be SundayPlease see Saturday Delivery business rules section for more information.  Applies only if SubVersion is greater than or equal to 2007
     *
     * @var string
     */
    public string $sundayDelivery;
    /**
     * Sunday delivery disclaimer message.  Applies only if SubVersion is greater than or equal to 2007
     *
     * @var string
     */
    public string $sundayDeliveryDisclaimer;
    public function definedProperties(): array
    {
        return ['service' => 'Service', 'guaranteedIndicator' => 'GuaranteedIndicator', 'disclaimer' => 'Disclaimer', 'estimatedArrival' => 'EstimatedArrival', 'saturdayDelivery' => 'SaturdayDelivery', 'saturdayDeliveryDisclaimer' => 'SaturdayDeliveryDisclaimer', 'sundayDelivery' => 'SundayDelivery', 'sundayDeliveryDisclaimer' => 'SundayDeliveryDisclaimer'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for the the UPS service selected for a shipment.
     *
     * @return ServiceSummaryService
     */
    public function getService(): ServiceSummaryService
    {
        return $this->service;
    }
    /**
     * Container for the the UPS service selected for a shipment.
     *
     * @param ServiceSummaryService $service
     *
     * @return self
     */
    public function setService(ServiceSummaryService $service): self
    {
        $this->service = $service;
        return $this;
    }
    /**
     * Empty Tag. Indicates whether the service will be guaranteed or not.  Required for International Requests.
     *
     * @return string
     */
    public function getGuaranteedIndicator(): string
    {
        return $this->guaranteedIndicator;
    }
    /**
     * Empty Tag. Indicates whether the service will be guaranteed or not.  Required for International Requests.
     *
     * @param string $guaranteedIndicator
     *
     * @return self
     */
    public function setGuaranteedIndicator(string $guaranteedIndicator): self
    {
        $this->guaranteedIndicator = $guaranteedIndicator;
        return $this;
    }
    /**
     * The Disclaimer is provided based upon the origin and destination country or territory codes provided in the request document. The disclaimer is returned as a conditional statement to the validity of the service being guaranteed. The possible disclaimers that can be returned are available in the Service Guaranteed Disclaimers table.
     *
     * @return string
     */
    public function getDisclaimer(): string
    {
        return $this->disclaimer;
    }
    /**
     * The Disclaimer is provided based upon the origin and destination country or territory codes provided in the request document. The disclaimer is returned as a conditional statement to the validity of the service being guaranteed. The possible disclaimers that can be returned are available in the Service Guaranteed Disclaimers table.
     *
     * @param string $disclaimer
     *
     * @return self
     */
    public function setDisclaimer(string $disclaimer): self
    {
        $this->disclaimer = $disclaimer;
        return $this;
    }
    /**
     * Container for the Time-In-Transit arrival information by service
     *
     * @return ServiceSummaryEstimatedArrival
     */
    public function getEstimatedArrival(): ServiceSummaryEstimatedArrival
    {
        return $this->estimatedArrival;
    }
    /**
     * Container for the Time-In-Transit arrival information by service
     *
     * @param ServiceSummaryEstimatedArrival $estimatedArrival
     *
     * @return self
     */
    public function setEstimatedArrival(ServiceSummaryEstimatedArrival $estimatedArrival): self
    {
        $this->estimatedArrival = $estimatedArrival;
        return $this;
    }
    /**
     * Saturday delivery information for a service. Values are1 - Saturday Delivery Available with additional charges 0 - Saturday Delivery not available or no additional charge, please check Delivery Date to confirm if the Delivery will be SaturdayPlease see Saturday Delivery business rules section for more information.
     *
     * @return string
     */
    public function getSaturdayDelivery(): string
    {
        return $this->saturdayDelivery;
    }
    /**
     * Saturday delivery information for a service. Values are1 - Saturday Delivery Available with additional charges 0 - Saturday Delivery not available or no additional charge, please check Delivery Date to confirm if the Delivery will be SaturdayPlease see Saturday Delivery business rules section for more information.
     *
     * @param string $saturdayDelivery
     *
     * @return self
     */
    public function setSaturdayDelivery(string $saturdayDelivery): self
    {
        $this->saturdayDelivery = $saturdayDelivery;
        return $this;
    }
    /**
     * Saturday delivery disclaimer message.
     *
     * @return string
     */
    public function getSaturdayDeliveryDisclaimer(): string
    {
        return $this->saturdayDeliveryDisclaimer;
    }
    /**
     * Saturday delivery disclaimer message.
     *
     * @param string $saturdayDeliveryDisclaimer
     *
     * @return self
     */
    public function setSaturdayDeliveryDisclaimer(string $saturdayDeliveryDisclaimer): self
    {
        $this->saturdayDeliveryDisclaimer = $saturdayDeliveryDisclaimer;
        return $this;
    }
    /**
     * Sunday delivery information for a service. Values are1 - Sunday Delivery Available with additional charges 0 - Sunday Delivery not available or no additional charge, please check Delivery Date to confirm if the Delivery will be SundayPlease see Saturday Delivery business rules section for more information.  Applies only if SubVersion is greater than or equal to 2007
     *
     * @return string
     */
    public function getSundayDelivery(): string
    {
        return $this->sundayDelivery;
    }
    /**
     * Sunday delivery information for a service. Values are1 - Sunday Delivery Available with additional charges 0 - Sunday Delivery not available or no additional charge, please check Delivery Date to confirm if the Delivery will be SundayPlease see Saturday Delivery business rules section for more information.  Applies only if SubVersion is greater than or equal to 2007
     *
     * @param string $sundayDelivery
     *
     * @return self
     */
    public function setSundayDelivery(string $sundayDelivery): self
    {
        $this->sundayDelivery = $sundayDelivery;
        return $this;
    }
    /**
     * Sunday delivery disclaimer message.  Applies only if SubVersion is greater than or equal to 2007
     *
     * @return string
     */
    public function getSundayDeliveryDisclaimer(): string
    {
        return $this->sundayDeliveryDisclaimer;
    }
    /**
     * Sunday delivery disclaimer message.  Applies only if SubVersion is greater than or equal to 2007
     *
     * @param string $sundayDeliveryDisclaimer
     *
     * @return self
     */
    public function setSundayDeliveryDisclaimer(string $sundayDeliveryDisclaimer): self
    {
        $this->sundayDeliveryDisclaimer = $sundayDeliveryDisclaimer;
        return $this;
    }
}