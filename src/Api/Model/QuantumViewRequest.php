<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class QuantumViewRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains QuantumView request criteria components.
     *
     * @var QuantumViewRequestRequest
     */
    public QuantumViewRequestRequest $request;
    /**
     * @var list<QuantumViewRequestSubscriptionRequest>
     */
    public array $subscriptionRequest;
    /**
     * Bookmarks the file for next retrieval. It is a base64Encoded String.
     * It contains the combination of SubscriberID + SubscriptionName + File Name if the request is for all data.
     * It contains SubscriberID  if the request is for unread data. When a response comes back with a bookmark it indicates that there is more data. To fetch the remaining data, the requester should come back with the bookmark added to the original request.
     *
     * @var string
     */
    public string $bookmark;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'subscriptionRequest' => 'SubscriptionRequest', 'bookmark' => 'Bookmark'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains QuantumView request criteria components.
     *
     * @return QuantumViewRequestRequest
     */
    public function getRequest(): QuantumViewRequestRequest
    {
        return $this->request;
    }
    /**
     * Contains QuantumView request criteria components.
     *
     * @param QuantumViewRequestRequest $request
     *
     * @return self
     */
    public function setRequest(QuantumViewRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * @return list<QuantumViewRequestSubscriptionRequest>
     */
    public function getSubscriptionRequest(): array
    {
        return $this->subscriptionRequest;
    }
    /**
     * @param list<QuantumViewRequestSubscriptionRequest> $subscriptionRequest
     *
     * @return self
     */
    public function setSubscriptionRequest(array $subscriptionRequest): self
    {
        $this->subscriptionRequest = $subscriptionRequest;
        return $this;
    }
    /**
     * Bookmarks the file for next retrieval. It is a base64Encoded String.
     * It contains the combination of SubscriberID + SubscriptionName + File Name if the request is for all data.
     * It contains SubscriberID  if the request is for unread data. When a response comes back with a bookmark it indicates that there is more data. To fetch the remaining data, the requester should come back with the bookmark added to the original request.
     *
     * @return string
     */
    public function getBookmark(): string
    {
        return $this->bookmark;
    }
    /**
     * Bookmarks the file for next retrieval. It is a base64Encoded String.
     * It contains the combination of SubscriberID + SubscriptionName + File Name if the request is for all data.
     * It contains SubscriberID  if the request is for unread data. When a response comes back with a bookmark it indicates that there is more data. To fetch the remaining data, the requester should come back with the bookmark added to the original request.
     *
     * @param string $bookmark
     *
     * @return self
     */
    public function setBookmark(string $bookmark): self
    {
        $this->bookmark = $bookmark;
        return $this;
    }
}