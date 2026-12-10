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
class PickupGetServiceCenterFacilitiesRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Request', $data)) {
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('PickupPiece', $data)) {
            $values = [];
            foreach ($data['PickupPiece'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequestPickupPiece::class, 'json', $context);
            }
            $object->pickupPiece = $values;
            unset($data['PickupPiece']);
        }
        if (\array_key_exists('OriginAddress', $data)) {
            $object->originAddress = $this->denormalizer->denormalize($data['OriginAddress'], \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequestOriginAddress::class, 'json', $context);
            unset($data['OriginAddress']);
        }
        if (\array_key_exists('DestinationAddress', $data)) {
            $object->destinationAddress = $this->denormalizer->denormalize($data['DestinationAddress'], \ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequestDestinationAddress::class, 'json', $context);
            unset($data['DestinationAddress']);
        }
        if (\array_key_exists('Locale', $data)) {
            $object->locale = $data['Locale'];
            unset($data['Locale']);
        }
        if (\array_key_exists('ProximitySearchIndicator', $data)) {
            $object->proximitySearchIndicator = $data['ProximitySearchIndicator'];
            unset($data['ProximitySearchIndicator']);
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
        $normalized = $data->request === null ? null : $this->normalizer->normalize($data->request, 'json', $context);
        $dataArray['Request'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $values = null;
        if (null !== $data->pickupPiece) {
            $values = [];
            foreach ($data->pickupPiece as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
        }
        $dataArray['PickupPiece'] = $values;
        if (array_key_exists('originAddress', get_object_vars($data)) && null !== ($data->originAddress ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->originAddress, 'json', $context);
            $dataArray['OriginAddress'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('destinationAddress', get_object_vars($data)) && null !== ($data->destinationAddress ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->destinationAddress, 'json', $context);
            $dataArray['DestinationAddress'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        $dataArray['Locale'] = $data->locale;
        if (array_key_exists('proximitySearchIndicator', get_object_vars($data)) && null !== ($data->proximitySearchIndicator ?? null)) {
            $dataArray['ProximitySearchIndicator'] = $data->proximitySearchIndicator;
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
        return [\ShipStream\Ups\Api\Model\PickupGetServiceCenterFacilitiesRequest::class => false];
    }
}