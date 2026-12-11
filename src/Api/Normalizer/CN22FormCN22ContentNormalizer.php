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
class CN22FormCN22ContentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\CN22FormCN22Content::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\CN22FormCN22Content::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\CN22FormCN22Content();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('CN22ContentQuantity', $data)) {
            $object->cN22ContentQuantity = $data['CN22ContentQuantity'];
            unset($data['CN22ContentQuantity']);
        }
        if (\array_key_exists('CN22ContentDescription', $data)) {
            $object->cN22ContentDescription = $data['CN22ContentDescription'];
            unset($data['CN22ContentDescription']);
        }
        if (\array_key_exists('CN22ContentWeight', $data)) {
            $object->cN22ContentWeight = $this->denormalizer->denormalize($data['CN22ContentWeight'], \ShipStream\Ups\Api\Model\CN22ContentCN22ContentWeight::class, 'json', $context);
            unset($data['CN22ContentWeight']);
        }
        if (\array_key_exists('CN22ContentTotalValue', $data)) {
            $object->cN22ContentTotalValue = $data['CN22ContentTotalValue'];
            unset($data['CN22ContentTotalValue']);
        }
        if (\array_key_exists('CN22ContentCurrencyCode', $data)) {
            $object->cN22ContentCurrencyCode = $data['CN22ContentCurrencyCode'];
            unset($data['CN22ContentCurrencyCode']);
        }
        if (\array_key_exists('CN22ContentCountryOfOrigin', $data)) {
            $object->cN22ContentCountryOfOrigin = $data['CN22ContentCountryOfOrigin'];
            unset($data['CN22ContentCountryOfOrigin']);
        }
        if (\array_key_exists('CN22ContentTariffNumber', $data)) {
            $object->cN22ContentTariffNumber = $data['CN22ContentTariffNumber'];
            unset($data['CN22ContentTariffNumber']);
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
        $dataArray['CN22ContentQuantity'] = $data->cN22ContentQuantity;
        $dataArray['CN22ContentDescription'] = $data->cN22ContentDescription;
        $normalized = $data->cN22ContentWeight === null ? null : $this->normalizer->normalize($data->cN22ContentWeight, 'json', $context);
        $dataArray['CN22ContentWeight'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $dataArray['CN22ContentTotalValue'] = $data->cN22ContentTotalValue;
        $dataArray['CN22ContentCurrencyCode'] = $data->cN22ContentCurrencyCode;
        if (array_key_exists('cN22ContentCountryOfOrigin', get_object_vars($data)) && null !== ($data->cN22ContentCountryOfOrigin ?? null)) {
            $dataArray['CN22ContentCountryOfOrigin'] = $data->cN22ContentCountryOfOrigin;
        }
        if (array_key_exists('cN22ContentTariffNumber', get_object_vars($data)) && null !== ($data->cN22ContentTariffNumber ?? null)) {
            $dataArray['CN22ContentTariffNumber'] = $data->cN22ContentTariffNumber;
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
        return [\ShipStream\Ups\Api\Model\CN22FormCN22Content::class => false];
    }
}