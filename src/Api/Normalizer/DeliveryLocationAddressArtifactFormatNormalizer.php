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
class DeliveryLocationAddressArtifactFormatNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\DeliveryLocationAddressArtifactFormat::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\DeliveryLocationAddressArtifactFormat::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\DeliveryLocationAddressArtifactFormat();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ConsigneeName', $data)) {
            $object->consigneeName = $data['ConsigneeName'];
            unset($data['ConsigneeName']);
        }
        if (\array_key_exists('StreetNumberLow', $data)) {
            $object->streetNumberLow = $data['StreetNumberLow'];
            unset($data['StreetNumberLow']);
        }
        if (\array_key_exists('StreetPrefix', $data)) {
            $object->streetPrefix = $data['StreetPrefix'];
            unset($data['StreetPrefix']);
        }
        if (\array_key_exists('StreetName', $data)) {
            $object->streetName = $data['StreetName'];
            unset($data['StreetName']);
        }
        if (\array_key_exists('StreetType', $data)) {
            $object->streetType = $data['StreetType'];
            unset($data['StreetType']);
        }
        if (\array_key_exists('StreetSuffix', $data)) {
            $object->streetSuffix = $data['StreetSuffix'];
            unset($data['StreetSuffix']);
        }
        if (\array_key_exists('BuildingName', $data)) {
            $object->buildingName = $data['BuildingName'];
            unset($data['BuildingName']);
        }
        if (\array_key_exists('AddressExtendedInformation', $data)) {
            $values = [];
            foreach ($data['AddressExtendedInformation'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\AddressArtifactFormatAddressExtendedInformation::class, 'json', $context);
            }
            $object->addressExtendedInformation = $values;
            unset($data['AddressExtendedInformation']);
        }
        if (\array_key_exists('PoliticalDivision3', $data)) {
            $object->politicalDivision3 = $data['PoliticalDivision3'];
            unset($data['PoliticalDivision3']);
        }
        if (\array_key_exists('PoliticalDivision2', $data)) {
            $object->politicalDivision2 = $data['PoliticalDivision2'];
            unset($data['PoliticalDivision2']);
        }
        if (\array_key_exists('PoliticalDivision1', $data)) {
            $object->politicalDivision1 = $data['PoliticalDivision1'];
            unset($data['PoliticalDivision1']);
        }
        if (\array_key_exists('CountryCode', $data)) {
            $object->countryCode = $data['CountryCode'];
            unset($data['CountryCode']);
        }
        if (\array_key_exists('PostcodePrimaryLow', $data)) {
            $object->postcodePrimaryLow = $data['PostcodePrimaryLow'];
            unset($data['PostcodePrimaryLow']);
        }
        if (\array_key_exists('PostcodeExtendedLow', $data)) {
            $object->postcodeExtendedLow = $data['PostcodeExtendedLow'];
            unset($data['PostcodeExtendedLow']);
        }
        if (\array_key_exists('ResidentialAddressIndicator', $data)) {
            $object->residentialAddressIndicator = $data['ResidentialAddressIndicator'];
            unset($data['ResidentialAddressIndicator']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('consigneeName', get_object_vars($data)) && null !== ($data->consigneeName ?? null)) {
            $dataArray['ConsigneeName'] = $data->consigneeName;
        }
        if (array_key_exists('streetNumberLow', get_object_vars($data)) && null !== ($data->streetNumberLow ?? null)) {
            $dataArray['StreetNumberLow'] = $data->streetNumberLow;
        }
        if (array_key_exists('streetPrefix', get_object_vars($data)) && null !== ($data->streetPrefix ?? null)) {
            $dataArray['StreetPrefix'] = $data->streetPrefix;
        }
        if (array_key_exists('streetName', get_object_vars($data)) && null !== ($data->streetName ?? null)) {
            $dataArray['StreetName'] = $data->streetName;
        }
        if (array_key_exists('streetType', get_object_vars($data)) && null !== ($data->streetType ?? null)) {
            $dataArray['StreetType'] = $data->streetType;
        }
        if (array_key_exists('streetSuffix', get_object_vars($data)) && null !== ($data->streetSuffix ?? null)) {
            $dataArray['StreetSuffix'] = $data->streetSuffix;
        }
        if (array_key_exists('buildingName', get_object_vars($data)) && null !== ($data->buildingName ?? null)) {
            $dataArray['BuildingName'] = $data->buildingName;
        }
        if (array_key_exists('addressExtendedInformation', get_object_vars($data)) && null !== ($data->addressExtendedInformation ?? null)) {
            $values = [];
            foreach ($data->addressExtendedInformation as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['AddressExtendedInformation'] = $values;
        }
        if (array_key_exists('politicalDivision3', get_object_vars($data)) && null !== ($data->politicalDivision3 ?? null)) {
            $dataArray['PoliticalDivision3'] = $data->politicalDivision3;
        }
        if (array_key_exists('politicalDivision2', get_object_vars($data)) && null !== ($data->politicalDivision2 ?? null)) {
            $dataArray['PoliticalDivision2'] = $data->politicalDivision2;
        }
        if (array_key_exists('politicalDivision1', get_object_vars($data)) && null !== ($data->politicalDivision1 ?? null)) {
            $dataArray['PoliticalDivision1'] = $data->politicalDivision1;
        }
        if (array_key_exists('countryCode', get_object_vars($data)) && null !== ($data->countryCode ?? null)) {
            $dataArray['CountryCode'] = $data->countryCode;
        }
        if (array_key_exists('postcodePrimaryLow', get_object_vars($data)) && null !== ($data->postcodePrimaryLow ?? null)) {
            $dataArray['PostcodePrimaryLow'] = $data->postcodePrimaryLow;
        }
        if (array_key_exists('postcodeExtendedLow', get_object_vars($data)) && null !== ($data->postcodeExtendedLow ?? null)) {
            $dataArray['PostcodeExtendedLow'] = $data->postcodeExtendedLow;
        }
        $dataArray['ResidentialAddressIndicator'] = $data->residentialAddressIndicator;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\DeliveryLocationAddressArtifactFormat::class => false];
    }
}