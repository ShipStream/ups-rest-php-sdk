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
class ServiceCenterLocationPickupFacilitiesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ServiceCenterLocationPickupFacilities::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ServiceCenterLocationPickupFacilities::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ServiceCenterLocationPickupFacilities();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Name', $data)) {
            $object->name = $data['Name'];
            unset($data['Name']);
        }
        if (\array_key_exists('Address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['Address'], \ShipStream\Ups\Api\Model\PickupFacilitiesAddress::class, 'json', $context);
            unset($data['Address']);
        }
        if (\array_key_exists('SLIC', $data)) {
            $object->sLIC = $data['SLIC'];
            unset($data['SLIC']);
        }
        if (\array_key_exists('Type', $data)) {
            $object->type = $data['Type'];
            unset($data['Type']);
        }
        if (\array_key_exists('Timezone', $data)) {
            $object->timezone = $data['Timezone'];
            unset($data['Timezone']);
        }
        if (\array_key_exists('Phone', $data)) {
            $object->phone = $data['Phone'];
            unset($data['Phone']);
        }
        if (\array_key_exists('Fax', $data)) {
            $object->fax = $data['Fax'];
            unset($data['Fax']);
        }
        if (\array_key_exists('FacilityTime', $data)) {
            $object->facilityTime = $this->denormalizer->denormalize($data['FacilityTime'], \ShipStream\Ups\Api\Model\PickupFacilitiesFacilityTime::class, 'json', $context);
            unset($data['FacilityTime']);
        }
        if (\array_key_exists('AirportCode', $data)) {
            $object->airportCode = $data['AirportCode'];
            unset($data['AirportCode']);
        }
        if (\array_key_exists('SortCode', $data)) {
            $object->sortCode = $data['SortCode'];
            unset($data['SortCode']);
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
        $dataArray['Name'] = $data->name;
        $normalized = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $context);
        $dataArray['Address'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $dataArray['SLIC'] = $data->sLIC;
        $dataArray['Type'] = $data->type;
        $dataArray['Timezone'] = $data->timezone;
        $dataArray['Phone'] = $data->phone;
        $dataArray['Fax'] = $data->fax;
        if (array_key_exists('facilityTime', get_object_vars($data)) && null !== ($data->facilityTime ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->facilityTime, 'json', $context);
            $dataArray['FacilityTime'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('airportCode', get_object_vars($data)) && null !== ($data->airportCode ?? null)) {
            $dataArray['AirportCode'] = $data->airportCode;
        }
        if (array_key_exists('sortCode', get_object_vars($data)) && null !== ($data->sortCode ?? null)) {
            $dataArray['SortCode'] = $data->sortCode;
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
        return [\ShipStream\Ups\Api\Model\ServiceCenterLocationPickupFacilities::class => false];
    }
}