<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentDGSignatoryInfo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Name of the person signing the declaration.
     * 
     * Note: The name of person or department he/she is employed with, are both acceptable.
     *
     * @var string
     */
    public string $name;
    /**
     * Title of the person signing the declaration.
     * Note: The title of the person or department he/she is employed with, are both acceptable.
     *
     * @var string
     */
    public string $title;
    /**
     * The city of the Signatory.
     *
     * @var string
     */
    public string $place;
    /**
     * Date of signing the declaration form.  Valid format is YYYYMMDD.
     *
     * @var string
     */
    public string $date;
    /**
     * Valid values:
     * 01 = Shipment level
     * 02 = Package level
     *   Valid only for the Shipper Declaration paper. If missing or invalid DGPaperImage will be returned at package level.
     *
     * @var string
     */
    public string $shipperDeclaration;
    /**
     * Dangerous Goods Paper Upload Only Indicator. DG Paper will not be returned in response if UploadOnlyIndicator present.
     *
     * @var string
     */
    public string $uploadOnlyIndicator;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'title' => 'Title', 'place' => 'Place', 'date' => 'Date', 'shipperDeclaration' => 'ShipperDeclaration', 'uploadOnlyIndicator' => 'UploadOnlyIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Name of the person signing the declaration.
     *
     * Note: The name of person or department he/she is employed with, are both acceptable.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Name of the person signing the declaration.
     *
     * Note: The name of person or department he/she is employed with, are both acceptable.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }
    /**
     * Title of the person signing the declaration.
     * Note: The title of the person or department he/she is employed with, are both acceptable.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }
    /**
     * Title of the person signing the declaration.
     * Note: The title of the person or department he/she is employed with, are both acceptable.
     *
     * @param string $title
     *
     * @return self
     */
    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }
    /**
     * The city of the Signatory.
     *
     * @return string
     */
    public function getPlace(): string
    {
        return $this->place;
    }
    /**
     * The city of the Signatory.
     *
     * @param string $place
     *
     * @return self
     */
    public function setPlace(string $place): self
    {
        $this->place = $place;
        return $this;
    }
    /**
     * Date of signing the declaration form.  Valid format is YYYYMMDD.
     *
     * @return string
     */
    public function getDate(): string
    {
        return $this->date;
    }
    /**
     * Date of signing the declaration form.  Valid format is YYYYMMDD.
     *
     * @param string $date
     *
     * @return self
     */
    public function setDate(string $date): self
    {
        $this->date = $date;
        return $this;
    }
    /**
     * Valid values:
     * 01 = Shipment level
     * 02 = Package level
     *   Valid only for the Shipper Declaration paper. If missing or invalid DGPaperImage will be returned at package level.
     *
     * @return string
     */
    public function getShipperDeclaration(): string
    {
        return $this->shipperDeclaration;
    }
    /**
     * Valid values:
     * 01 = Shipment level
     * 02 = Package level
     *   Valid only for the Shipper Declaration paper. If missing or invalid DGPaperImage will be returned at package level.
     *
     * @param string $shipperDeclaration
     *
     * @return self
     */
    public function setShipperDeclaration(string $shipperDeclaration): self
    {
        $this->shipperDeclaration = $shipperDeclaration;
        return $this;
    }
    /**
     * Dangerous Goods Paper Upload Only Indicator. DG Paper will not be returned in response if UploadOnlyIndicator present.
     *
     * @return string
     */
    public function getUploadOnlyIndicator(): string
    {
        return $this->uploadOnlyIndicator;
    }
    /**
     * Dangerous Goods Paper Upload Only Indicator. DG Paper will not be returned in response if UploadOnlyIndicator present.
     *
     * @param string $uploadOnlyIndicator
     *
     * @return self
     */
    public function setUploadOnlyIndicator(string $uploadOnlyIndicator): self
    {
        $this->uploadOnlyIndicator = $uploadOnlyIndicator;
        return $this;
    }
}