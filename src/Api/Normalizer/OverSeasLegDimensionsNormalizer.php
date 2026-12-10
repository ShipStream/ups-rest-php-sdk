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
class OverSeasLegDimensionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\OverSeasLegDimensions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\OverSeasLegDimensions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\OverSeasLegDimensions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Volume', $data)) {
            $object->volume = $data['Volume'];
            unset($data['Volume']);
        }
        if (\array_key_exists('Height', $data)) {
            $object->height = $data['Height'];
            unset($data['Height']);
        }
        if (\array_key_exists('Length', $data)) {
            $object->length = $data['Length'];
            unset($data['Length']);
        }
        if (\array_key_exists('Width', $data)) {
            $object->width = $data['Width'];
            unset($data['Width']);
        }
        if (\array_key_exists('UnitOfMeasurement', $data)) {
            $object->unitOfMeasurement = $this->denormalizer->denormalize($data['UnitOfMeasurement'], \ShipStream\Ups\Api\Model\DimensionsUnitOfMeasurement::class, 'json', $context);
            unset($data['UnitOfMeasurement']);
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
        if (array_key_exists('volume', get_object_vars($data)) && null !== ($data->volume ?? null)) {
            $dataArray['Volume'] = $data->volume;
        }
        $dataArray['Height'] = $data->height;
        $dataArray['Length'] = $data->length;
        $dataArray['Width'] = $data->width;
        $normalized = $data->unitOfMeasurement === null ? null : $this->normalizer->normalize($data->unitOfMeasurement, 'json', $context);
        $dataArray['UnitOfMeasurement'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\OverSeasLegDimensions::class => false];
    }
}