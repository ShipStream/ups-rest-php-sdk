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
class RateResultChargeDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RateResultChargeDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RateResultChargeDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RateResultChargeDetail();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ChargeCode', $data)) {
            $object->chargeCode = $data['ChargeCode'];
            unset($data['ChargeCode']);
        }
        if (\array_key_exists('ChargeDescription', $data)) {
            $object->chargeDescription = $data['ChargeDescription'];
            unset($data['ChargeDescription']);
        }
        if (\array_key_exists('ChargeAmount', $data)) {
            $object->chargeAmount = $data['ChargeAmount'];
            unset($data['ChargeAmount']);
        }
        if (\array_key_exists('IncentedAmount', $data)) {
            $object->incentedAmount = $data['IncentedAmount'];
            unset($data['IncentedAmount']);
        }
        if (\array_key_exists('TaxAmount', $data)) {
            $object->taxAmount = $data['TaxAmount'];
            unset($data['TaxAmount']);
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
        $dataArray['ChargeCode'] = $data->chargeCode;
        if (array_key_exists('chargeDescription', get_object_vars($data)) && null !== ($data->chargeDescription ?? null)) {
            $dataArray['ChargeDescription'] = $data->chargeDescription;
        }
        $dataArray['ChargeAmount'] = $data->chargeAmount;
        if (array_key_exists('incentedAmount', get_object_vars($data)) && null !== ($data->incentedAmount ?? null)) {
            $dataArray['IncentedAmount'] = $data->incentedAmount;
        }
        if (array_key_exists('taxAmount', get_object_vars($data)) && null !== ($data->taxAmount ?? null)) {
            $dataArray['TaxAmount'] = $data->taxAmount;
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
        return [\ShipStream\Ups\Api\Model\RateResultChargeDetail::class => false];
    }
}