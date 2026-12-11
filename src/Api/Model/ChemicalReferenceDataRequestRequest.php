<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ChemicalReferenceDataRequestRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<string>
     */
    public array $requestOption;
    /**
     * When UPS introduces new elements in the response that are not associated with new request elements, Subversion is used. This ensures backward compatibility.
     * 
     * To get such elements you need to have the right Subversion. The value of the subversion is explained in the Response element Description.
     * 
     * Format: YYMM = Year and month of the release.
     * 
     * Example: 1801 = 2018 January  Supported values: 1801
     *
     * @var string
     */
    public string $subVersion;
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @var RequestTransactionReference
     */
    public RequestTransactionReference $transactionReference;
    public function definedProperties(): array
    {
        return ['requestOption' => 'RequestOption', 'subVersion' => 'SubVersion', 'transactionReference' => 'TransactionReference'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<string>
     */
    public function getRequestOption(): array
    {
        return $this->requestOption;
    }
    /**
     * @param list<string> $requestOption
     *
     * @return self
     */
    public function setRequestOption(array $requestOption): self
    {
        $this->requestOption = $requestOption;
        return $this;
    }
    /**
     * When UPS introduces new elements in the response that are not associated with new request elements, Subversion is used. This ensures backward compatibility.
     *
     * To get such elements you need to have the right Subversion. The value of the subversion is explained in the Response element Description.
     *
     * Format: YYMM = Year and month of the release.
     *
     * Example: 1801 = 2018 January  Supported values: 1801
     *
     * @return string
     */
    public function getSubVersion(): string
    {
        return $this->subVersion;
    }
    /**
     * When UPS introduces new elements in the response that are not associated with new request elements, Subversion is used. This ensures backward compatibility.
     *
     * To get such elements you need to have the right Subversion. The value of the subversion is explained in the Response element Description.
     *
     * Format: YYMM = Year and month of the release.
     *
     * Example: 1801 = 2018 January  Supported values: 1801
     *
     * @param string $subVersion
     *
     * @return self
     */
    public function setSubVersion(string $subVersion): self
    {
        $this->subVersion = $subVersion;
        return $this;
    }
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @return RequestTransactionReference
     */
    public function getTransactionReference(): RequestTransactionReference
    {
        return $this->transactionReference;
    }
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @param RequestTransactionReference $transactionReference
     *
     * @return self
     */
    public function setTransactionReference(RequestTransactionReference $transactionReference): self
    {
        $this->transactionReference = $transactionReference;
        return $this;
    }
}