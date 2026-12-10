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
class ShipmentShipmentRatingOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentShipmentRatingOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentShipmentRatingOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentShipmentRatingOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('NegotiatedRatesIndicator', $data)) {
            $object->negotiatedRatesIndicator = $data['NegotiatedRatesIndicator'];
            unset($data['NegotiatedRatesIndicator']);
        }
        if (\array_key_exists('FRSShipmentIndicator', $data)) {
            $object->fRSShipmentIndicator = $data['FRSShipmentIndicator'];
            unset($data['FRSShipmentIndicator']);
        }
        if (\array_key_exists('RateChartIndicator', $data)) {
            $object->rateChartIndicator = $data['RateChartIndicator'];
            unset($data['RateChartIndicator']);
        }
        if (\array_key_exists('TPFCNegotiatedRatesIndicator', $data)) {
            $object->tPFCNegotiatedRatesIndicator = $data['TPFCNegotiatedRatesIndicator'];
            unset($data['TPFCNegotiatedRatesIndicator']);
        }
        if (\array_key_exists('UserLevelDiscountIndicator', $data)) {
            $object->userLevelDiscountIndicator = $data['UserLevelDiscountIndicator'];
            unset($data['UserLevelDiscountIndicator']);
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
        if (array_key_exists('negotiatedRatesIndicator', get_object_vars($data)) && null !== ($data->negotiatedRatesIndicator ?? null)) {
            $dataArray['NegotiatedRatesIndicator'] = $data->negotiatedRatesIndicator;
        }
        if (array_key_exists('fRSShipmentIndicator', get_object_vars($data)) && null !== ($data->fRSShipmentIndicator ?? null)) {
            $dataArray['FRSShipmentIndicator'] = $data->fRSShipmentIndicator;
        }
        if (array_key_exists('rateChartIndicator', get_object_vars($data)) && null !== ($data->rateChartIndicator ?? null)) {
            $dataArray['RateChartIndicator'] = $data->rateChartIndicator;
        }
        if (array_key_exists('tPFCNegotiatedRatesIndicator', get_object_vars($data)) && null !== ($data->tPFCNegotiatedRatesIndicator ?? null)) {
            $dataArray['TPFCNegotiatedRatesIndicator'] = $data->tPFCNegotiatedRatesIndicator;
        }
        if (array_key_exists('userLevelDiscountIndicator', get_object_vars($data)) && null !== ($data->userLevelDiscountIndicator ?? null)) {
            $dataArray['UserLevelDiscountIndicator'] = $data->userLevelDiscountIndicator;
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
        return [\ShipStream\Ups\Api\Model\ShipmentShipmentRatingOptions::class => false];
    }
}