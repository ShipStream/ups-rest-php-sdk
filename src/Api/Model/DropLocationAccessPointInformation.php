<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationAccessPointInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Public Access Point ID associated with UPS access point.
     *
     * @var string
     */
    public string $publicAccessPointID;
    /**
     * Image URL associated with UPS access point.
     *
     * @var string
     */
    public string $imageURL;
    /**
     * Container to hold list for business classification.
     *
     * @var AccessPointInformationBusinessClassificationList
     */
    public AccessPointInformationBusinessClassificationList $businessClassificationList;
    /**
     * Container for UPS AccessPoint status.
     *
     * @var AccessPointInformationAccessPointStatus
     */
    public AccessPointInformationAccessPointStatus $accessPointStatus;
    /**
     * Holds the value of facility SLIC of Access Point Location. Not implemented currently. For future use.
     *
     * @var string
     */
    public string $facilitySLIC;
    /**
     * Container to hold the list of private networks.
     *
     * @var AccessPointInformationPrivateNetworkList
     */
    public AccessPointInformationPrivateNetworkList $privateNetworkList;
    /**
     * Container to hold the status of shipping or DRC/DCO availability of a UPS Access Point.
     *
     * @var AccessPointInformationAvailability
     */
    public AccessPointInformationAvailability $availability;
    public function definedProperties(): array
    {
        return ['publicAccessPointID' => 'PublicAccessPointID', 'imageURL' => 'ImageURL', 'businessClassificationList' => 'BusinessClassificationList', 'accessPointStatus' => 'AccessPointStatus', 'facilitySLIC' => 'FacilitySLIC', 'privateNetworkList' => 'PrivateNetworkList', 'availability' => 'Availability'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The Public Access Point ID associated with UPS access point.
     *
     * @return string
     */
    public function getPublicAccessPointID(): string
    {
        return $this->publicAccessPointID;
    }
    /**
     * The Public Access Point ID associated with UPS access point.
     *
     * @param string $publicAccessPointID
     *
     * @return self
     */
    public function setPublicAccessPointID(string $publicAccessPointID): self
    {
        $this->publicAccessPointID = $publicAccessPointID;
        return $this;
    }
    /**
     * Image URL associated with UPS access point.
     *
     * @return string
     */
    public function getImageURL(): string
    {
        return $this->imageURL;
    }
    /**
     * Image URL associated with UPS access point.
     *
     * @param string $imageURL
     *
     * @return self
     */
    public function setImageURL(string $imageURL): self
    {
        $this->imageURL = $imageURL;
        return $this;
    }
    /**
     * Container to hold list for business classification.
     *
     * @return AccessPointInformationBusinessClassificationList
     */
    public function getBusinessClassificationList(): AccessPointInformationBusinessClassificationList
    {
        return $this->businessClassificationList;
    }
    /**
     * Container to hold list for business classification.
     *
     * @param AccessPointInformationBusinessClassificationList $businessClassificationList
     *
     * @return self
     */
    public function setBusinessClassificationList(AccessPointInformationBusinessClassificationList $businessClassificationList): self
    {
        $this->businessClassificationList = $businessClassificationList;
        return $this;
    }
    /**
     * Container for UPS AccessPoint status.
     *
     * @return AccessPointInformationAccessPointStatus
     */
    public function getAccessPointStatus(): AccessPointInformationAccessPointStatus
    {
        return $this->accessPointStatus;
    }
    /**
     * Container for UPS AccessPoint status.
     *
     * @param AccessPointInformationAccessPointStatus $accessPointStatus
     *
     * @return self
     */
    public function setAccessPointStatus(AccessPointInformationAccessPointStatus $accessPointStatus): self
    {
        $this->accessPointStatus = $accessPointStatus;
        return $this;
    }
    /**
     * Holds the value of facility SLIC of Access Point Location. Not implemented currently. For future use.
     *
     * @return string
     */
    public function getFacilitySLIC(): string
    {
        return $this->facilitySLIC;
    }
    /**
     * Holds the value of facility SLIC of Access Point Location. Not implemented currently. For future use.
     *
     * @param string $facilitySLIC
     *
     * @return self
     */
    public function setFacilitySLIC(string $facilitySLIC): self
    {
        $this->facilitySLIC = $facilitySLIC;
        return $this;
    }
    /**
     * Container to hold the list of private networks.
     *
     * @return AccessPointInformationPrivateNetworkList
     */
    public function getPrivateNetworkList(): AccessPointInformationPrivateNetworkList
    {
        return $this->privateNetworkList;
    }
    /**
     * Container to hold the list of private networks.
     *
     * @param AccessPointInformationPrivateNetworkList $privateNetworkList
     *
     * @return self
     */
    public function setPrivateNetworkList(AccessPointInformationPrivateNetworkList $privateNetworkList): self
    {
        $this->privateNetworkList = $privateNetworkList;
        return $this;
    }
    /**
     * Container to hold the status of shipping or DRC/DCO availability of a UPS Access Point.
     *
     * @return AccessPointInformationAvailability
     */
    public function getAvailability(): AccessPointInformationAvailability
    {
        return $this->availability;
    }
    /**
     * Container to hold the status of shipping or DRC/DCO availability of a UPS Access Point.
     *
     * @param AccessPointInformationAvailability $availability
     *
     * @return self
     */
    public function setAvailability(AccessPointInformationAvailability $availability): self
    {
        $this->availability = $availability;
        return $this;
    }
}