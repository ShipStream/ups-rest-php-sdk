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
class ShipmentResultsNegotiatedRateChargesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentResultsNegotiatedRateCharges::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentResultsNegotiatedRateCharges::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentResultsNegotiatedRateCharges();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ItemizedCharges', $data)) {
            $values = [];
            foreach ($data['ItemizedCharges'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\NegotiatedRateChargesItemizedCharges::class, 'json', $context);
            }
            $object->itemizedCharges = $values;
            unset($data['ItemizedCharges']);
        }
        if (\array_key_exists('TaxCharges', $data)) {
            $values_1 = [];
            foreach ($data['TaxCharges'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\NegotiatedRateChargesTaxCharges::class, 'json', $context);
            }
            $object->taxCharges = $values_1;
            unset($data['TaxCharges']);
        }
        if (\array_key_exists('TotalCharge', $data)) {
            $object->totalCharge = $this->denormalizer->denormalize($data['TotalCharge'], \ShipStream\Ups\Api\Model\NegotiatedRateChargesTotalCharge::class, 'json', $context);
            unset($data['TotalCharge']);
        }
        if (\array_key_exists('TotalChargesWithTaxes', $data)) {
            $object->totalChargesWithTaxes = $this->denormalizer->denormalize($data['TotalChargesWithTaxes'], \ShipStream\Ups\Api\Model\NegotiatedRateChargesTotalChargesWithTaxes::class, 'json', $context);
            unset($data['TotalChargesWithTaxes']);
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
        if (array_key_exists('itemizedCharges', get_object_vars($data)) && null !== ($data->itemizedCharges ?? null)) {
            $values = [];
            foreach ($data->itemizedCharges as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['ItemizedCharges'] = $values;
        }
        if (array_key_exists('taxCharges', get_object_vars($data)) && null !== ($data->taxCharges ?? null)) {
            $values_1 = [];
            foreach ($data->taxCharges as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['TaxCharges'] = $values_1;
        }
        if (array_key_exists('totalCharge', get_object_vars($data)) && null !== ($data->totalCharge ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->totalCharge, 'json', $context);
            $dataArray['TotalCharge'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('totalChargesWithTaxes', get_object_vars($data)) && null !== ($data->totalChargesWithTaxes ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->totalChargesWithTaxes, 'json', $context);
            $dataArray['TotalChargesWithTaxes'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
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
        return [\ShipStream\Ups\Api\Model\ShipmentResultsNegotiatedRateCharges::class => false];
    }
}