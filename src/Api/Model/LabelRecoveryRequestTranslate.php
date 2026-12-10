<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryRequestTranslate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Language code. The language codes are three letter language codes. Supported languages are:
     * - eng - English
     * - spa - Spanish
     * - ita - Italian
     * - fra - French
     * - deu - German
     * - por -Portuguese
     * - nld – Dutch
     * - dan - Danish
     * - fin - Finnish
     * - swe – Swedish
     * - nor – Norwegian
     * 
     *
     * @var string
     */
    public string $languageCode;
    /**
     * Valid dialect codes are:
     * - CA - Canada
     * - GB - Great Britain
     * - US - United States
     * - 97 – Not Applicable
     * 
     *
     * @var string
     */
    public string $dialectCode;
    /**
     * Used to specify what will be translated.
     * Valid code:
     * 01 = label direction instructions and receipt
     *
     * @var string
     */
    public string $code;
    public function definedProperties(): array
    {
        return ['languageCode' => 'LanguageCode', 'dialectCode' => 'DialectCode', 'code' => 'Code'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The Language code. The language codes are three letter language codes. Supported languages are:
     * - eng - English
     * - spa - Spanish
     * - ita - Italian
     * - fra - French
     * - deu - German
     * - por -Portuguese
     * - nld – Dutch
     * - dan - Danish
     * - fin - Finnish
     * - swe – Swedish
     * - nor – Norwegian
     *
     * @return string
     */
    public function getLanguageCode(): string
    {
        return $this->languageCode;
    }
    /**
     * The Language code. The language codes are three letter language codes. Supported languages are:
     * - eng - English
     * - spa - Spanish
     * - ita - Italian
     * - fra - French
     * - deu - German
     * - por -Portuguese
     * - nld – Dutch
     * - dan - Danish
     * - fin - Finnish
     * - swe – Swedish
     * - nor – Norwegian
     *
     * @param string $languageCode
     *
     * @return self
     */
    public function setLanguageCode(string $languageCode): self
    {
        $this->languageCode = $languageCode;
        return $this;
    }
    /**
     * Valid dialect codes are:
     * - CA - Canada
     * - GB - Great Britain
     * - US - United States
     * - 97 – Not Applicable
     *
     * @return string
     */
    public function getDialectCode(): string
    {
        return $this->dialectCode;
    }
    /**
     * Valid dialect codes are:
     * - CA - Canada
     * - GB - Great Britain
     * - US - United States
     * - 97 – Not Applicable
     *
     * @param string $dialectCode
     *
     * @return self
     */
    public function setDialectCode(string $dialectCode): self
    {
        $this->dialectCode = $dialectCode;
        return $this;
    }
    /**
     * Used to specify what will be translated.
     * Valid code:
     * 01 = label direction instructions and receipt
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Used to specify what will be translated.
     * Valid code:
     * 01 = label direction instructions and receipt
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
}