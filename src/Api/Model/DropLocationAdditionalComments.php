<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationAdditionalComments implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for CommentType Code and Text.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<AdditionalCommentsCommentType>
     */
    public array $commentType;
    public function definedProperties(): array
    {
        return ['commentType' => 'CommentType'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for CommentType Code and Text.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<AdditionalCommentsCommentType>
     */
    public function getCommentType(): array
    {
        return $this->commentType;
    }
    /**
     * Container for CommentType Code and Text.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<AdditionalCommentsCommentType> $commentType
     *
     * @return self
     */
    public function setCommentType(array $commentType): self
    {
        $this->commentType = $commentType;
        return $this;
    }
}