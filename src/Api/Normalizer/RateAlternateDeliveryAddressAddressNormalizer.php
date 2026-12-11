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
class RateAlternateDeliveryAddressAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RateAlternateDeliveryAddressAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RateAlternateDeliveryAddressAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RateAlternateDeliveryAddressAddress();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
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
        if (\array_key_exists('StateProvinceCode', $data)) {
            $object->stateProvinceCode = $data['StateProvinceCode'];
            unset($data['StateProvinceCode']);
        }
        if (\array_key_exists('PostalCode', $data)) {
            $object->postalCode = $data['PostalCode'];
            unset($data['PostalCode']);
        }
        if (\array_key_exists('CountryCode', $data)) {
            $object->countryCode = $data['CountryCode'];
            unset($data['CountryCode']);
        }
        if (\array_key_exists('ResidentialAddressIndicator', $data)) {
            $object->residentialAddressIndicator = $data['ResidentialAddressIndicator'];
            unset($data['ResidentialAddressIndicator']);
        }
        if (\array_key_exists('POBoxIndicator', $data)) {
            $object->pOBoxIndicator = $data['POBoxIndicator'];
            unset($data['POBoxIndicator']);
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
        $values = null;
        if (null !== $data->addressLine) {
            $values = [];
            foreach ($data->addressLine as $value) {
                $values[] = $value;
            }
        }
        $dataArray['AddressLine'] = $values;
        if (array_key_exists('city', get_object_vars($data)) && null !== ($data->city ?? null)) {
            $dataArray['City'] = $data->city;
        }
        if (array_key_exists('stateProvinceCode', get_object_vars($data)) && null !== ($data->stateProvinceCode ?? null)) {
            $dataArray['StateProvinceCode'] = $data->stateProvinceCode;
        }
        if (array_key_exists('postalCode', get_object_vars($data)) && null !== ($data->postalCode ?? null)) {
            $dataArray['PostalCode'] = $data->postalCode;
        }
        $dataArray['CountryCode'] = $data->countryCode;
        if (array_key_exists('residentialAddressIndicator', get_object_vars($data)) && null !== ($data->residentialAddressIndicator ?? null)) {
            $dataArray['ResidentialAddressIndicator'] = $data->residentialAddressIndicator;
        }
        if (array_key_exists('pOBoxIndicator', get_object_vars($data)) && null !== ($data->pOBoxIndicator ?? null)) {
            $dataArray['POBoxIndicator'] = $data->pOBoxIndicator;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\RateAlternateDeliveryAddressAddress::class => false];
    }
}