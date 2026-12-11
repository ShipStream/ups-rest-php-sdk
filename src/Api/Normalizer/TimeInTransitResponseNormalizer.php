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
class TimeInTransitResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\TimeInTransitResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\TimeInTransitResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\TimeInTransitResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('validationList', $data)) {
            $object->validationList = $this->denormalizer->denormalize($data['validationList'], \ShipStream\Ups\Api\Model\ValidationList::class, 'json', $context);
            unset($data['validationList']);
        }
        if (\array_key_exists('destinationPickList', $data)) {
            $values = [];
            foreach ($data['destinationPickList'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\CandidateAddress::class, 'json', $context);
            }
            $object->destinationPickList = $values;
            unset($data['destinationPickList']);
        }
        if (\array_key_exists('originPickList', $data)) {
            $values_1 = [];
            foreach ($data['originPickList'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\CandidateAddress::class, 'json', $context);
            }
            $object->originPickList = $values_1;
            unset($data['originPickList']);
        }
        if (\array_key_exists('emsResponse', $data)) {
            $object->emsResponse = $this->denormalizer->denormalize($data['emsResponse'], \ShipStream\Ups\Api\Model\EmsResponse::class, 'json', $context);
            unset($data['emsResponse']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('validationList', get_object_vars($data)) && null !== ($data->validationList ?? null)) {
            $normalized = $this->normalizer->normalize($data->validationList, 'json', $context);
            $dataArray['validationList'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('destinationPickList', get_object_vars($data)) && null !== ($data->destinationPickList ?? null)) {
            $values = [];
            foreach ($data->destinationPickList as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['destinationPickList'] = $values;
        }
        if (array_key_exists('originPickList', get_object_vars($data)) && null !== ($data->originPickList ?? null)) {
            $values_1 = [];
            foreach ($data->originPickList as $value_1) {
                $normalized_2 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['originPickList'] = $values_1;
        }
        if (array_key_exists('emsResponse', get_object_vars($data)) && null !== ($data->emsResponse ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->emsResponse, 'json', $context);
            $dataArray['emsResponse'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\TimeInTransitResponse::class => false];
    }
}