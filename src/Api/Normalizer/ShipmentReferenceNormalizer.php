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
class ShipmentReferenceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentReference::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentReference::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentReference();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Number', $data)) {
            $object->number = $this->denormalizer->denormalize($data['Number'], \ShipStream\Ups\Api\Model\ReferenceNumber::class, 'json', $context);
            unset($data['Number']);
        }
        if (\array_key_exists('BarCodeIndicator', $data)) {
            $object->barCodeIndicator = $data['BarCodeIndicator'];
            unset($data['BarCodeIndicator']);
        }
        if (\array_key_exists('NumberOfCartons', $data)) {
            $object->numberOfCartons = $data['NumberOfCartons'];
            unset($data['NumberOfCartons']);
        }
        if (\array_key_exists('Weight', $data)) {
            $object->weight = $this->denormalizer->denormalize($data['Weight'], \ShipStream\Ups\Api\Model\ReferenceWeight::class, 'json', $context);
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
        $normalized = $data->number === null ? null : $this->normalizer->normalize($data->number, 'json', $context);
        $dataArray['Number'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('barCodeIndicator', get_object_vars($data)) && null !== ($data->barCodeIndicator ?? null)) {
            $dataArray['BarCodeIndicator'] = $data->barCodeIndicator;
        }
        if (array_key_exists('numberOfCartons', get_object_vars($data)) && null !== ($data->numberOfCartons ?? null)) {
            $dataArray['NumberOfCartons'] = $data->numberOfCartons;
        }
        if (array_key_exists('weight', get_object_vars($data)) && null !== ($data->weight ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->weight, 'json', $context);
            $dataArray['Weight'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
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
        return [\ShipStream\Ups\Api\Model\ShipmentReference::class => false];
    }
}