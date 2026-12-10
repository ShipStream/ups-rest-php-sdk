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
class TimeInTransitServiceSummaryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\TimeInTransitServiceSummary::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\TimeInTransitServiceSummary::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\TimeInTransitServiceSummary();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\ServiceSummaryService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('GuaranteedIndicator', $data)) {
            $object->guaranteedIndicator = $data['GuaranteedIndicator'];
            unset($data['GuaranteedIndicator']);
        }
        if (\array_key_exists('Disclaimer', $data)) {
            $object->disclaimer = $data['Disclaimer'];
            unset($data['Disclaimer']);
        }
        if (\array_key_exists('EstimatedArrival', $data)) {
            $object->estimatedArrival = $this->denormalizer->denormalize($data['EstimatedArrival'], \ShipStream\Ups\Api\Model\ServiceSummaryEstimatedArrival::class, 'json', $context);
            unset($data['EstimatedArrival']);
        }
        if (\array_key_exists('SaturdayDelivery', $data)) {
            $object->saturdayDelivery = $data['SaturdayDelivery'];
            unset($data['SaturdayDelivery']);
        }
        if (\array_key_exists('SaturdayDeliveryDisclaimer', $data)) {
            $object->saturdayDeliveryDisclaimer = $data['SaturdayDeliveryDisclaimer'];
            unset($data['SaturdayDeliveryDisclaimer']);
        }
        if (\array_key_exists('SundayDelivery', $data)) {
            $object->sundayDelivery = $data['SundayDelivery'];
            unset($data['SundayDelivery']);
        }
        if (\array_key_exists('SundayDeliveryDisclaimer', $data)) {
            $object->sundayDeliveryDisclaimer = $data['SundayDeliveryDisclaimer'];
            unset($data['SundayDeliveryDisclaimer']);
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
        $normalized = $data->service === null ? null : $this->normalizer->normalize($data->service, 'json', $context);
        $dataArray['Service'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('guaranteedIndicator', get_object_vars($data)) && null !== ($data->guaranteedIndicator ?? null)) {
            $dataArray['GuaranteedIndicator'] = $data->guaranteedIndicator;
        }
        if (array_key_exists('disclaimer', get_object_vars($data)) && null !== ($data->disclaimer ?? null)) {
            $dataArray['Disclaimer'] = $data->disclaimer;
        }
        $normalized_1 = $data->estimatedArrival === null ? null : $this->normalizer->normalize($data->estimatedArrival, 'json', $context);
        $dataArray['EstimatedArrival'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('saturdayDelivery', get_object_vars($data)) && null !== ($data->saturdayDelivery ?? null)) {
            $dataArray['SaturdayDelivery'] = $data->saturdayDelivery;
        }
        if (array_key_exists('saturdayDeliveryDisclaimer', get_object_vars($data)) && null !== ($data->saturdayDeliveryDisclaimer ?? null)) {
            $dataArray['SaturdayDeliveryDisclaimer'] = $data->saturdayDeliveryDisclaimer;
        }
        if (array_key_exists('sundayDelivery', get_object_vars($data)) && null !== ($data->sundayDelivery ?? null)) {
            $dataArray['SundayDelivery'] = $data->sundayDelivery;
        }
        if (array_key_exists('sundayDeliveryDisclaimer', get_object_vars($data)) && null !== ($data->sundayDeliveryDisclaimer ?? null)) {
            $dataArray['SundayDeliveryDisclaimer'] = $data->sundayDeliveryDisclaimer;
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
        return [\ShipStream\Ups\Api\Model\TimeInTransitServiceSummary::class => false];
    }
}