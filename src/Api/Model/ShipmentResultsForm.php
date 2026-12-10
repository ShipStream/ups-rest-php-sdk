<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResultsForm implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code that indicates the type of form.
     * 
     * Valid values: 01 - All Requested International Forms.
     *
     * @var string
     */
    public string $code;
    /**
     * Description that indicates the type of form. Possible Values. All Requested International Forms.
     *
     * @var string
     */
    public string $description;
    /**
     * Container tag for the International forms image.
     *
     * @var ShipmentResultsFormImage
     */
    public ShipmentResultsFormImage $image;
    /**
     * Unique Id for later retrieval of saved version of the completed international forms. Always returned when code = 01. 01 represents international forms.
     *
     * @var string
     */
    public string $formGroupId;
    /**
     * Contains description text which identifies the group of International forms. This element is part of both request and response. This element does not appear on the forms.
     *
     * @var string
     */
    public string $formGroupIdName;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description', 'image' => 'Image', 'formGroupId' => 'FormGroupId', 'formGroupIdName' => 'FormGroupIdName'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Code that indicates the type of form.
     *
     * Valid values: 01 - All Requested International Forms.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code that indicates the type of form.
     *
     * Valid values: 01 - All Requested International Forms.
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
     * Description that indicates the type of form. Possible Values. All Requested International Forms.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description that indicates the type of form. Possible Values. All Requested International Forms.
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
    /**
     * Container tag for the International forms image.
     *
     * @return ShipmentResultsFormImage
     */
    public function getImage(): ShipmentResultsFormImage
    {
        return $this->image;
    }
    /**
     * Container tag for the International forms image.
     *
     * @param ShipmentResultsFormImage $image
     *
     * @return self
     */
    public function setImage(ShipmentResultsFormImage $image): self
    {
        $this->image = $image;
        return $this;
    }
    /**
     * Unique Id for later retrieval of saved version of the completed international forms. Always returned when code = 01. 01 represents international forms.
     *
     * @return string
     */
    public function getFormGroupId(): string
    {
        return $this->formGroupId;
    }
    /**
     * Unique Id for later retrieval of saved version of the completed international forms. Always returned when code = 01. 01 represents international forms.
     *
     * @param string $formGroupId
     *
     * @return self
     */
    public function setFormGroupId(string $formGroupId): self
    {
        $this->formGroupId = $formGroupId;
        return $this;
    }
    /**
     * Contains description text which identifies the group of International forms. This element is part of both request and response. This element does not appear on the forms.
     *
     * @return string
     */
    public function getFormGroupIdName(): string
    {
        return $this->formGroupIdName;
    }
    /**
     * Contains description text which identifies the group of International forms. This element is part of both request and response. This element does not appear on the forms.
     *
     * @param string $formGroupIdName
     *
     * @return self
     */
    public function setFormGroupIdName(string $formGroupIdName): self
    {
        $this->formGroupIdName = $formGroupIdName;
        return $this;
    }
}