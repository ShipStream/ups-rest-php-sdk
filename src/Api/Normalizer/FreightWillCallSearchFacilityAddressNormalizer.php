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
class FreightWillCallSearchFacilityAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightWillCallSearchFacilityAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightWillCallSearchFacilityAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightWillCallSearchFacilityAddress();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('SLIC', $data)) {
            $object->sLIC = $data['SLIC'];
            unset($data['SLIC']);
        }
        if (\array_key_exists('AddressLine', $data)) {
            $values = [];
            foreach ($data['AddressLine'] as $value) {
                $values[] = $value;
            }
            $object->addressLine = $values;
            unset($data['AddressLine']);
        }
        if (\array_key_exists('City', $data)) {
            $object->city = $data['City'];
            unset($data['City']);
        }
        if (\array_key_exists('PostalCodePrimaryLow', $data)) {
            $object->postalCodePrimaryLow = $data['PostalCodePrimaryLow'];
            unset($data['PostalCodePrimaryLow']);
        }
        if (\array_key_exists('PostalCodeExtendedLow', $data)) {
            $object->postalCodeExtendedLow = $data['PostalCodeExtendedLow'];
            unset($data['PostalCodeExtendedLow']);
        }
        if (\array_key_exists('State', $data)) {
            $object->state = $data['State'];
            unset($data['State']);
        }
        if (\array_key_exists('CountryCode', $data)) {
            $object->countryCode = $data['CountryCode'];
            unset($data['CountryCode']);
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
        if (array_key_exists('sLIC', get_object_vars($data)) && null !== ($data->sLIC ?? null)) {
            $dataArray['SLIC'] = $data->sLIC;
        }
        if (array_key_exists('addressLine', get_object_vars($data)) && null !== ($data->addressLine ?? null)) {
            $values = [];
            foreach ($data->addressLine as $value) {
                $values[] = $value;
            }
            $dataArray['AddressLine'] = $values;
        }
        if (array_key_exists('city', get_object_vars($data)) && null !== ($data->city ?? null)) {
            $dataArray['City'] = $data->city;
        }
        if (array_key_exists('postalCodePrimaryLow', get_object_vars($data)) && null !== ($data->postalCodePrimaryLow ?? null)) {
            $dataArray['PostalCodePrimaryLow'] = $data->postalCodePrimaryLow;
        }
        if (array_key_exists('postalCodeExtendedLow', get_object_vars($data)) && null !== ($data->postalCodeExtendedLow ?? null)) {
            $dataArray['PostalCodeExtendedLow'] = $data->postalCodeExtendedLow;
        }
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null)) {
            $dataArray['State'] = $data->state;
        }
        $dataArray['CountryCode'] = $data->countryCode;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\FreightWillCallSearchFacilityAddress::class => false];
    }
}