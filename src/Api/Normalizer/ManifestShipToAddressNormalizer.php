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
class ManifestShipToAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ManifestShipToAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ManifestShipToAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ManifestShipToAddress();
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
        if (\array_key_exists('AddressLine1', $data)) {
            $object->addressLine1 = $data['AddressLine1'];
            unset($data['AddressLine1']);
        }
        if (\array_key_exists('AddressLine2', $data)) {
            $object->addressLine2 = $data['AddressLine2'];
            unset($data['AddressLine2']);
        }
        if (\array_key_exists('AddressLine3', $data)) {
            $object->addressLine3 = $data['AddressLine3'];
            unset($data['AddressLine3']);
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
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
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
        if (array_key_exists('addressLine1', get_object_vars($data)) && null !== ($data->addressLine1 ?? null)) {
            $dataArray['AddressLine1'] = $data->addressLine1;
        }
        if (array_key_exists('addressLine2', get_object_vars($data)) && null !== ($data->addressLine2 ?? null)) {
            $dataArray['AddressLine2'] = $data->addressLine2;
        }
        if (array_key_exists('addressLine3', get_object_vars($data)) && null !== ($data->addressLine3 ?? null)) {
            $dataArray['AddressLine3'] = $data->addressLine3;
        }
        if (array_key_exists('city', get_object_vars($data)) && null !== ($data->city ?? null)) {
            $dataArray['City'] = $data->city;
        }
        if (array_key_exists('stateProvinceCode', get_object_vars($data)) && null !== ($data->stateProvinceCode ?? null)) {
            $dataArray['StateProvinceCode'] = $data->stateProvinceCode;
        }
        if (array_key_exists('postalCode', get_object_vars($data)) && null !== ($data->postalCode ?? null)) {
            $dataArray['PostalCode'] = $data->postalCode;
        }
        if (array_key_exists('countryCode', get_object_vars($data)) && null !== ($data->countryCode ?? null)) {
            $dataArray['CountryCode'] = $data->countryCode;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\ManifestShipToAddress::class => false];
    }
}