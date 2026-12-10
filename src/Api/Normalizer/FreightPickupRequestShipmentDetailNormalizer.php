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
class FreightPickupRequestShipmentDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentDetail();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('HazmatIndicator', $data)) {
            $object->hazmatIndicator = $data['HazmatIndicator'];
            unset($data['HazmatIndicator']);
        }
        if (\array_key_exists('PackagingType', $data)) {
            $object->packagingType = $this->denormalizer->denormalize($data['PackagingType'], \ShipStream\Ups\Api\Model\ShipmentDetailPackagingType::class, 'json', $context);
            unset($data['PackagingType']);
        }
        if (\array_key_exists('NumberOfPieces', $data)) {
            $object->numberOfPieces = $data['NumberOfPieces'];
            unset($data['NumberOfPieces']);
        }
        if (\array_key_exists('DescriptionOfCommodity', $data)) {
            $object->descriptionOfCommodity = $data['DescriptionOfCommodity'];
            unset($data['DescriptionOfCommodity']);
        }
        if (\array_key_exists('Weight', $data)) {
            $object->weight = $this->denormalizer->denormalize($data['Weight'], \ShipStream\Ups\Api\Model\ShipmentDetailWeight::class, 'json', $context);
            unset($data['Weight']);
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
        if (array_key_exists('hazmatIndicator', get_object_vars($data)) && null !== ($data->hazmatIndicator ?? null)) {
            $dataArray['HazmatIndicator'] = $data->hazmatIndicator;
        }
        $normalized = $data->packagingType === null ? null : $this->normalizer->normalize($data->packagingType, 'json', $context);
        $dataArray['PackagingType'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $dataArray['NumberOfPieces'] = $data->numberOfPieces;
        $dataArray['DescriptionOfCommodity'] = $data->descriptionOfCommodity;
        $normalized_1 = $data->weight === null ? null : $this->normalizer->normalize($data->weight, 'json', $context);
        $dataArray['Weight'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\FreightPickupRequestShipmentDetail::class => false];
    }
}