<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationIVR implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains the name of the IVR file that relates to this drop location. The file is an audio recording of information related to the location.
     * ONLY FOR IVR.
     *
     * @var string
     */
    public string $phraseID;
    /**
     * Indicates to the response recipient that the information has changed, and a new audio file should be produced.
     * ONLY FOR IVR.
     *
     * @var string
     */
    public string $textToSpeechIndicator;
    public function definedProperties(): array
    {
        return ['phraseID' => 'PhraseID', 'textToSpeechIndicator' => 'TextToSpeechIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains the name of the IVR file that relates to this drop location. The file is an audio recording of information related to the location.
     * ONLY FOR IVR.
     *
     * @return string
     */
    public function getPhraseID(): string
    {
        return $this->phraseID;
    }
    /**
     * Contains the name of the IVR file that relates to this drop location. The file is an audio recording of information related to the location.
     * ONLY FOR IVR.
     *
     * @param string $phraseID
     *
     * @return self
     */
    public function setPhraseID(string $phraseID): self
    {
        $this->phraseID = $phraseID;
        return $this;
    }
    /**
     * Indicates to the response recipient that the information has changed, and a new audio file should be produced.
     * ONLY FOR IVR.
     *
     * @return string
     */
    public function getTextToSpeechIndicator(): string
    {
        return $this->textToSpeechIndicator;
    }
    /**
     * Indicates to the response recipient that the information has changed, and a new audio file should be produced.
     * ONLY FOR IVR.
     *
     * @param string $textToSpeechIndicator
     *
     * @return self
     */
    public function setTextToSpeechIndicator(string $textToSpeechIndicator): self
    {
        $this->textToSpeechIndicator = $textToSpeechIndicator;
        return $this;
    }
}