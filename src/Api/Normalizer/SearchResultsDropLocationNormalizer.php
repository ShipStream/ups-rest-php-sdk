<?php

namespace ShipStream\Ups\Api\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use ShipStream\Ups\Api\Runtime\Normalizer\CheckArray;
use ShipStream\Ups\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class SearchResultsDropLocationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\SearchResultsDropLocation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\SearchResultsDropLocation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\SearchResultsDropLocation();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('LocationID', $data)) {
            $object->locationID = $data['LocationID'];
            unset($data['LocationID']);
        }
        if (\array_key_exists('OriginOrDestination', $data)) {
            $object->originOrDestination = $data['OriginOrDestination'];
            unset($data['OriginOrDestination']);
        }
        if (\array_key_exists('IVR', $data)) {
            $object->iVR = $this->denormalizer->denormalize($data['IVR'], \ShipStream\Ups\Api\Model\DropLocationIVR::class, 'json', $context);
            unset($data['IVR']);
        }
        if (\array_key_exists('Geocode', $data)) {
            $object->geocode = $this->denormalizer->denormalize($data['Geocode'], \ShipStream\Ups\Api\Model\DropLocationGeocode::class, 'json', $context);
            unset($data['Geocode']);
        }
        if (\array_key_exists('AddressKeyFormat', $data)) {
            $object->addressKeyFormat = $this->denormalizer->denormalize($data['AddressKeyFormat'], \ShipStream\Ups\Api\Model\DropLocationAddressKeyFormat::class, 'json', $context);
            unset($data['AddressKeyFormat']);
        }
        if (\array_key_exists('PhoneNumber', $data)) {
            $values = [];
            foreach ($data['PhoneNumber'] as $value) {
                $values[] = $value;
            }
            $object->phoneNumber = $values;
            unset($data['PhoneNumber']);
        }
        if (\array_key_exists('FaxNumber', $data)) {
            $object->faxNumber = $data['FaxNumber'];
            unset($data['FaxNumber']);
        }
        if (\array_key_exists('EMailAddress', $data)) {
            $object->eMailAddress = $data['EMailAddress'];
            unset($data['EMailAddress']);
        }
        if (\array_key_exists('LocationAttribute', $data)) {
            $values_1 = [];
            foreach ($data['LocationAttribute'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\DropLocationLocationAttribute::class, 'json', $context);
            }
            $object->locationAttribute = $values_1;
            unset($data['LocationAttribute']);
        }
        if (\array_key_exists('Distance', $data)) {
            $object->distance = $this->denormalizer->denormalize($data['Distance'], \ShipStream\Ups\Api\Model\DropLocationDistance::class, 'json', $context);
            unset($data['Distance']);
        }
        if (\array_key_exists('SpecialInstructions', $data)) {
            $values_2 = [];
            foreach ($data['SpecialInstructions'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \ShipStream\Ups\Api\Model\DropLocationSpecialInstructions::class, 'json', $context);
            }
            $object->specialInstructions = $values_2;
            unset($data['SpecialInstructions']);
        }
        if (\array_key_exists('LatestGroundDropOffTime', $data)) {
            $values_3 = [];
            foreach ($data['LatestGroundDropOffTime'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->latestGroundDropOffTime = $values_3;
            unset($data['LatestGroundDropOffTime']);
        }
        if (\array_key_exists('LatestAirDropOffTime', $data)) {
            $values_4 = [];
            foreach ($data['LatestAirDropOffTime'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->latestAirDropOffTime = $values_4;
            unset($data['LatestAirDropOffTime']);
        }
        if (\array_key_exists('AdditionalChargeIndicator', $data)) {
            $object->additionalChargeIndicator = $data['AdditionalChargeIndicator'];
            unset($data['AdditionalChargeIndicator']);
        }
        if (\array_key_exists('StandardHoursOfOperation', $data)) {
            $object->standardHoursOfOperation = $data['StandardHoursOfOperation'];
            unset($data['StandardHoursOfOperation']);
        }
        if (\array_key_exists('NonStandardHoursOfOperation', $data)) {
            $object->nonStandardHoursOfOperation = $data['NonStandardHoursOfOperation'];
            unset($data['NonStandardHoursOfOperation']);
        }
        if (\array_key_exists('WillCallHoursOfOperation', $data)) {
            $object->willCallHoursOfOperation = $data['WillCallHoursOfOperation'];
            unset($data['WillCallHoursOfOperation']);
        }
        if (\array_key_exists('Number', $data)) {
            $object->number = $data['Number'];
            unset($data['Number']);
        }
        if (\array_key_exists('HomePageURL', $data)) {
            $object->homePageURL = $data['HomePageURL'];
            unset($data['HomePageURL']);
        }
        if (\array_key_exists('Comments', $data)) {
            $object->comments = $data['Comments'];
            unset($data['Comments']);
        }
        if (\array_key_exists('AdditionalComments', $data)) {
            $object->additionalComments = $this->denormalizer->denormalize($data['AdditionalComments'], \ShipStream\Ups\Api\Model\DropLocationAdditionalComments::class, 'json', $context);
            unset($data['AdditionalComments']);
        }
        if (\array_key_exists('Disclaimer', $data)) {
            $values_5 = [];
            foreach ($data['Disclaimer'] as $value_5) {
                $values_5[] = $value_5;
            }
            $object->disclaimer = $values_5;
            unset($data['Disclaimer']);
        }
        if (\array_key_exists('SLIC', $data)) {
            $object->sLIC = $data['SLIC'];
            unset($data['SLIC']);
        }
        if (\array_key_exists('Timezone', $data)) {
            $object->timezone = $data['Timezone'];
            unset($data['Timezone']);
        }
        if (\array_key_exists('FacilityType', $data)) {
            $object->facilityType = $data['FacilityType'];
            unset($data['FacilityType']);
        }
        if (\array_key_exists('OperatingHours', $data)) {
            $object->operatingHours = $this->denormalizer->denormalize($data['OperatingHours'], \ShipStream\Ups\Api\Model\DropLocationOperatingHours::class, 'json', $context);
            unset($data['OperatingHours']);
        }
        if (\array_key_exists('LocalizedInstruction', $data)) {
            $values_6 = [];
            foreach ($data['LocalizedInstruction'] as $value_6) {
                $values_6[] = $this->denormalizer->denormalize($value_6, \ShipStream\Ups\Api\Model\DropLocationLocalizedInstruction::class, 'json', $context);
            }
            $object->localizedInstruction = $values_6;
            unset($data['LocalizedInstruction']);
        }
        if (\array_key_exists('PromotionInformation', $data)) {
            $values_7 = [];
            foreach ($data['PromotionInformation'] as $value_7) {
                $values_7[] = $this->denormalizer->denormalize($value_7, \ShipStream\Ups\Api\Model\DropLocationPromotionInformation::class, 'json', $context);
            }
            $object->promotionInformation = $values_7;
            unset($data['PromotionInformation']);
        }
        if (\array_key_exists('SortCode', $data)) {
            $object->sortCode = $this->denormalizer->denormalize($data['SortCode'], \ShipStream\Ups\Api\Model\DropLocationSortCode::class, 'json', $context);
            unset($data['SortCode']);
        }
        if (\array_key_exists('ServiceOfferingList', $data)) {
            $object->serviceOfferingList = $this->denormalizer->denormalize($data['ServiceOfferingList'], \ShipStream\Ups\Api\Model\DropLocationServiceOfferingList::class, 'json', $context);
            unset($data['ServiceOfferingList']);
        }
        if (\array_key_exists('DisplayPhoneNumberIndicator', $data)) {
            $object->displayPhoneNumberIndicator = $data['DisplayPhoneNumberIndicator'];
            unset($data['DisplayPhoneNumberIndicator']);
        }
        if (\array_key_exists('AccessPointInformation', $data)) {
            $object->accessPointInformation = $this->denormalizer->denormalize($data['AccessPointInformation'], \ShipStream\Ups\Api\Model\DropLocationAccessPointInformation::class, 'json', $context);
            unset($data['AccessPointInformation']);
        }
        if (\array_key_exists('LocationImage', $data)) {
            $object->locationImage = $this->denormalizer->denormalize($data['LocationImage'], \ShipStream\Ups\Api\Model\DropLocationLocationImage::class, 'json', $context);
            unset($data['LocationImage']);
        }
        if (\array_key_exists('LocationNewIndicator', $data)) {
            $object->locationNewIndicator = $data['LocationNewIndicator'];
            unset($data['LocationNewIndicator']);
        }
        if (\array_key_exists('PromotionalLinkURL', $data)) {
            $object->promotionalLinkURL = $data['PromotionalLinkURL'];
            unset($data['PromotionalLinkURL']);
        }
        if (\array_key_exists('FeaturedRank', $data)) {
            $object->featuredRank = $data['FeaturedRank'];
            unset($data['FeaturedRank']);
        }
        if (\array_key_exists('WillCallLocationIndicator', $data)) {
            $object->willCallLocationIndicator = $data['WillCallLocationIndicator'];
            unset($data['WillCallLocationIndicator']);
        }
        foreach ($data as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_8;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['LocationID'] = $data->locationID;
        $dataArray['OriginOrDestination'] = $data->originOrDestination;
        $normalized = $data->iVR === null ? null : $this->normalizer->normalize($data->iVR, 'json', $context);
        $dataArray['IVR'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->geocode === null ? null : $this->normalizer->normalize($data->geocode, 'json', $context);
        $dataArray['Geocode'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        $normalized_2 = $data->addressKeyFormat === null ? null : $this->normalizer->normalize($data->addressKeyFormat, 'json', $context);
        $dataArray['AddressKeyFormat'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        $values = null;
        if (null !== $data->phoneNumber) {
            $values = [];
            foreach ($data->phoneNumber as $value) {
                $values[] = $value;
            }
        }
        $dataArray['PhoneNumber'] = $values;
        if (array_key_exists('faxNumber', get_object_vars($data)) && null !== ($data->faxNumber ?? null)) {
            $dataArray['FaxNumber'] = $data->faxNumber;
        }
        if (array_key_exists('eMailAddress', get_object_vars($data)) && null !== ($data->eMailAddress ?? null)) {
            $dataArray['EMailAddress'] = $data->eMailAddress;
        }
        $values_1 = null;
        if (null !== $data->locationAttribute) {
            $values_1 = [];
            foreach ($data->locationAttribute as $value_1) {
                $normalized_3 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
        }
        $dataArray['LocationAttribute'] = $values_1;
        $normalized_4 = $data->distance === null ? null : $this->normalizer->normalize($data->distance, 'json', $context);
        $dataArray['Distance'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        if (array_key_exists('specialInstructions', get_object_vars($data)) && null !== ($data->specialInstructions ?? null)) {
            $values_2 = [];
            foreach ($data->specialInstructions as $value_2) {
                $normalized_5 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['SpecialInstructions'] = $values_2;
        }
        if (array_key_exists('latestGroundDropOffTime', get_object_vars($data)) && null !== ($data->latestGroundDropOffTime ?? null)) {
            $values_3 = [];
            foreach ($data->latestGroundDropOffTime as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['LatestGroundDropOffTime'] = $values_3;
        }
        if (array_key_exists('latestAirDropOffTime', get_object_vars($data)) && null !== ($data->latestAirDropOffTime ?? null)) {
            $values_4 = [];
            foreach ($data->latestAirDropOffTime as $value_4) {
                $values_4[] = $value_4;
            }
            $dataArray['LatestAirDropOffTime'] = $values_4;
        }
        if (array_key_exists('additionalChargeIndicator', get_object_vars($data)) && null !== ($data->additionalChargeIndicator ?? null)) {
            $dataArray['AdditionalChargeIndicator'] = $data->additionalChargeIndicator;
        }
        if (array_key_exists('standardHoursOfOperation', get_object_vars($data)) && null !== ($data->standardHoursOfOperation ?? null)) {
            $dataArray['StandardHoursOfOperation'] = $data->standardHoursOfOperation;
        }
        if (array_key_exists('nonStandardHoursOfOperation', get_object_vars($data)) && null !== ($data->nonStandardHoursOfOperation ?? null)) {
            $dataArray['NonStandardHoursOfOperation'] = $data->nonStandardHoursOfOperation;
        }
        if (array_key_exists('willCallHoursOfOperation', get_object_vars($data)) && null !== ($data->willCallHoursOfOperation ?? null)) {
            $dataArray['WillCallHoursOfOperation'] = $data->willCallHoursOfOperation;
        }
        if (array_key_exists('number', get_object_vars($data)) && null !== ($data->number ?? null)) {
            $dataArray['Number'] = $data->number;
        }
        if (array_key_exists('homePageURL', get_object_vars($data)) && null !== ($data->homePageURL ?? null)) {
            $dataArray['HomePageURL'] = $data->homePageURL;
        }
        if (array_key_exists('comments', get_object_vars($data)) && null !== ($data->comments ?? null)) {
            $dataArray['Comments'] = $data->comments;
        }
        if (array_key_exists('additionalComments', get_object_vars($data)) && null !== ($data->additionalComments ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->additionalComments, 'json', $context);
            $dataArray['AdditionalComments'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('disclaimer', get_object_vars($data)) && null !== ($data->disclaimer ?? null)) {
            $values_5 = [];
            foreach ($data->disclaimer as $value_5) {
                $values_5[] = $value_5;
            }
            $dataArray['Disclaimer'] = $values_5;
        }
        if (array_key_exists('sLIC', get_object_vars($data)) && null !== ($data->sLIC ?? null)) {
            $dataArray['SLIC'] = $data->sLIC;
        }
        $dataArray['Timezone'] = $data->timezone;
        if (array_key_exists('facilityType', get_object_vars($data)) && null !== ($data->facilityType ?? null)) {
            $dataArray['FacilityType'] = $data->facilityType;
        }
        if (array_key_exists('operatingHours', get_object_vars($data)) && null !== ($data->operatingHours ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->operatingHours, 'json', $context);
            $dataArray['OperatingHours'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('localizedInstruction', get_object_vars($data)) && null !== ($data->localizedInstruction ?? null)) {
            $values_6 = [];
            foreach ($data->localizedInstruction as $value_6) {
                $normalized_8 = $value_6 === null ? null : $this->normalizer->normalize($value_6, 'json', $context);
                $values_6[] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
            }
            $dataArray['LocalizedInstruction'] = $values_6;
        }
        if (array_key_exists('promotionInformation', get_object_vars($data)) && null !== ($data->promotionInformation ?? null)) {
            $values_7 = [];
            foreach ($data->promotionInformation as $value_7) {
                $normalized_9 = $value_7 === null ? null : $this->normalizer->normalize($value_7, 'json', $context);
                $values_7[] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
            }
            $dataArray['PromotionInformation'] = $values_7;
        }
        if (array_key_exists('sortCode', get_object_vars($data)) && null !== ($data->sortCode ?? null)) {
            $normalized_10 = $this->normalizer->normalize($data->sortCode, 'json', $context);
            $dataArray['SortCode'] = \is_iterable($normalized_10) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        if (array_key_exists('serviceOfferingList', get_object_vars($data)) && null !== ($data->serviceOfferingList ?? null)) {
            $normalized_11 = $this->normalizer->normalize($data->serviceOfferingList, 'json', $context);
            $dataArray['ServiceOfferingList'] = \is_iterable($normalized_11) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_11) : $normalized_11;
        }
        if (array_key_exists('displayPhoneNumberIndicator', get_object_vars($data)) && null !== ($data->displayPhoneNumberIndicator ?? null)) {
            $dataArray['DisplayPhoneNumberIndicator'] = $data->displayPhoneNumberIndicator;
        }
        if (array_key_exists('accessPointInformation', get_object_vars($data)) && null !== ($data->accessPointInformation ?? null)) {
            $normalized_12 = $this->normalizer->normalize($data->accessPointInformation, 'json', $context);
            $dataArray['AccessPointInformation'] = \is_iterable($normalized_12) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_12) : $normalized_12;
        }
        if (array_key_exists('locationImage', get_object_vars($data)) && null !== ($data->locationImage ?? null)) {
            $normalized_13 = $this->normalizer->normalize($data->locationImage, 'json', $context);
            $dataArray['LocationImage'] = \is_iterable($normalized_13) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_13) : $normalized_13;
        }
        if (array_key_exists('locationNewIndicator', get_object_vars($data)) && null !== ($data->locationNewIndicator ?? null)) {
            $dataArray['LocationNewIndicator'] = $data->locationNewIndicator;
        }
        if (array_key_exists('promotionalLinkURL', get_object_vars($data)) && null !== ($data->promotionalLinkURL ?? null)) {
            $dataArray['PromotionalLinkURL'] = $data->promotionalLinkURL;
        }
        if (array_key_exists('featuredRank', get_object_vars($data)) && null !== ($data->featuredRank ?? null)) {
            $dataArray['FeaturedRank'] = $data->featuredRank;
        }
        if (array_key_exists('willCallLocationIndicator', get_object_vars($data)) && null !== ($data->willCallLocationIndicator ?? null)) {
            $dataArray['WillCallLocationIndicator'] = $data->willCallLocationIndicator;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_8;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\SearchResultsDropLocation::class => false];
    }
}