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
class PickupCreationRequestPickupAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PickupCreationRequestPickupAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PickupCreationRequestPickupAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PickupCreationRequestPickupAddress();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('CompanyName', $data)) {
            $object->companyName = $data['CompanyName'];
            unset($data['CompanyName']);
        }
        if (\array_key_exists('ContactName', $data)) {
            $object->contactName = $data['ContactName'];
            unset($data['ContactName']);
        }
        if (\array_key_exists('AddressLine', $data)) {
            $values = [];
            foreach ($data['AddressLine'] as $value) {
                $values[] = $value;
            }
            $object->addressLine = $values;
            unset($data['AddressLine']);
        }
        if (\array_key_exists('Room', $data)) {
            $object->room = $data['Room'];
            unset($data['Room']);
        }
        if (\array_key_exists('Floor', $data)) {
            $object->floor = $data['Floor'];
            unset($data['Floor']);
        }
        if (\array_key_exists('City', $data)) {
            $object->city = $data['City'];
            unset($data['City']);
        }
        if (\array_key_exists('StateProvince', $data)) {
            $object->stateProvince = $data['StateProvince'];
            unset($data['StateProvince']);
        }
        if (\array_key_exists('Urbanization', $data)) {
            $object->urbanization = $data['Urbanization'];
            unset($data['Urbanization']);
        }
        if (\array_key_exists('PostalCode', $data)) {
            $object->postalCode = $data['PostalCode'];
            unset($data['PostalCode']);
        }
        if (\array_key_exists('CountryCode', $data)) {
            $object->countryCode = $data['CountryCode'];
            unset($data['CountryCode']);
        }
        if (\array_key_exists('ResidentialIndicator', $data)) {
            $object->residentialIndicator = $data['ResidentialIndicator'];
            unset($data['ResidentialIndicator']);
        }
        if (\array_key_exists('PickupPoint', $data)) {
            $object->pickupPoint = $data['PickupPoint'];
            unset($data['PickupPoint']);
        }
        if (\array_key_exists('Phone', $data)) {
            $object->phone = $this->denormalizer->denormalize($data['Phone'], \ShipStream\Ups\Api\Model\PickupAddressPhone::class, 'json', $context);
            unset($data['Phone']);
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
        $dataArray['CompanyName'] = $data->companyName;
        $dataArray['ContactName'] = $data->contactName;
        $values = null;
        if (null !== $data->addressLine) {
            $values = [];
            foreach ($data->addressLine as $value) {
                $values[] = $value;
            }
        }
        $dataArray['AddressLine'] = $values;
        if (array_key_exists('room', get_object_vars($data)) && null !== ($data->room ?? null)) {
            $dataArray['Room'] = $data->room;
        }
        if (array_key_exists('floor', get_object_vars($data)) && null !== ($data->floor ?? null)) {
            $dataArray['Floor'] = $data->floor;
        }
        $dataArray['City'] = $data->city;
        if (array_key_exists('stateProvince', get_object_vars($data)) && null !== ($data->stateProvince ?? null)) {
            $dataArray['StateProvince'] = $data->stateProvince;
        }
        if (array_key_exists('urbanization', get_object_vars($data)) && null !== ($data->urbanization ?? null)) {
            $dataArray['Urbanization'] = $data->urbanization;
        }
        if (array_key_exists('postalCode', get_object_vars($data)) && null !== ($data->postalCode ?? null)) {
            $dataArray['PostalCode'] = $data->postalCode;
        }
        $dataArray['CountryCode'] = $data->countryCode;
        $dataArray['ResidentialIndicator'] = $data->residentialIndicator;
        if (array_key_exists('pickupPoint', get_object_vars($data)) && null !== ($data->pickupPoint ?? null)) {
            $dataArray['PickupPoint'] = $data->pickupPoint;
        }
        $normalized = $data->phone === null ? null : $this->normalizer->normalize($data->phone, 'json', $context);
        $dataArray['Phone'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\PickupCreationRequestPickupAddress::class => false];
    }
}