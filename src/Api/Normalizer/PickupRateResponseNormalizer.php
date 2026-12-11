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
class PickupRateResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PickupRateResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PickupRateResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PickupRateResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Response', $data)) {
            $object->response = $this->denormalizer->denormalize($data['Response'], \ShipStream\Ups\Api\Model\PickupRateResponseResponse::class, 'json', $context);
            unset($data['Response']);
        }
        if (\array_key_exists('RateResult', $data)) {
            $object->rateResult = $this->denormalizer->denormalize($data['RateResult'], \ShipStream\Ups\Api\Model\PickupRateResponseRateResult::class, 'json', $context);
            unset($data['RateResult']);
        }
        if (\array_key_exists('WeekendServiceTerritoryIndicator', $data)) {
            $object->weekendServiceTerritoryIndicator = $data['WeekendServiceTerritoryIndicator'];
            unset($data['WeekendServiceTerritoryIndicator']);
        }
        if (\array_key_exists('WeekendServiceTerritory', $data)) {
            $object->weekendServiceTerritory = $this->denormalizer->denormalize($data['WeekendServiceTerritory'], \ShipStream\Ups\Api\Model\PickupRateResponseWeekendServiceTerritory::class, 'json', $context);
            unset($data['WeekendServiceTerritory']);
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
        $normalized = $data->response === null ? null : $this->normalizer->normalize($data->response, 'json', $context);
        $dataArray['Response'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->rateResult === null ? null : $this->normalizer->normalize($data->rateResult, 'json', $context);
        $dataArray['RateResult'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('weekendServiceTerritoryIndicator', get_object_vars($data)) && null !== ($data->weekendServiceTerritoryIndicator ?? null)) {
            $dataArray['WeekendServiceTerritoryIndicator'] = $data->weekendServiceTerritoryIndicator;
        }
        if (array_key_exists('weekendServiceTerritory', get_object_vars($data)) && null !== ($data->weekendServiceTerritory ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->weekendServiceTerritory, 'json', $context);
            $dataArray['WeekendServiceTerritory'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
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
        return [\ShipStream\Ups\Api\Model\PickupRateResponse::class => false];
    }
}