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
class ShipmentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\Shipment::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\Shipment::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\Shipment();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('inquiryNumber', $data)) {
            $object->inquiryNumber = $data['inquiryNumber'];
            unset($data['inquiryNumber']);
        }
        if (\array_key_exists('package', $data) && $data['package'] !== null) {
            $values = [];
            foreach ($data['package'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\Package::class, 'json', $context);
            }
            $object->package = $values;
            unset($data['package']);
        }
        elseif (\array_key_exists('package', $data)) {
            $object->package = null;
            unset($data['package']);
        }
        if (\array_key_exists('userRelation', $data)) {
            $values_1 = [];
            foreach ($data['userRelation'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->userRelation = $values_1;
            unset($data['userRelation']);
        }
        if (\array_key_exists('warnings', $data) && $data['warnings'] !== null) {
            $values_2 = [];
            foreach ($data['warnings'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \ShipStream\Ups\Api\Model\Warning::class, 'json', $context);
            }
            $object->warnings = $values_2;
            unset($data['warnings']);
        }
        elseif (\array_key_exists('warnings', $data)) {
            $object->warnings = null;
            unset($data['warnings']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('inquiryNumber', get_object_vars($data)) && null !== ($data->inquiryNumber ?? null)) {
            $dataArray['inquiryNumber'] = $data->inquiryNumber;
        }
        if (array_key_exists('package', get_object_vars($data)) && null !== ($data->package ?? null)) {
            $values = [];
            foreach ($data->package as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['package'] = $values;
        }
        if (array_key_exists('userRelation', get_object_vars($data)) && null !== ($data->userRelation ?? null)) {
            $values_1 = [];
            foreach ($data->userRelation as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['userRelation'] = $values_1;
        }
        if (array_key_exists('warnings', get_object_vars($data)) && null !== ($data->warnings ?? null)) {
            $values_2 = [];
            foreach ($data->warnings as $value_2) {
                $normalized_1 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['warnings'] = $values_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\Shipment::class => false];
    }
}