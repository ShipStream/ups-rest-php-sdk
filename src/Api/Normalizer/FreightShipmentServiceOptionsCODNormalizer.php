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
class FreightShipmentServiceOptionsCODNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsCOD::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsCOD::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsCOD();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('CODValue', $data)) {
            $object->cODValue = $this->denormalizer->denormalize($data['CODValue'], \ShipStream\Ups\Api\Model\CODCODValue::class, 'json', $context);
            unset($data['CODValue']);
        }
        if (\array_key_exists('CODPaymentMethod', $data)) {
            $object->cODPaymentMethod = $this->denormalizer->denormalize($data['CODPaymentMethod'], \ShipStream\Ups\Api\Model\CODCODPaymentMethod::class, 'json', $context);
            unset($data['CODPaymentMethod']);
        }
        if (\array_key_exists('CODBillingOption', $data)) {
            $object->cODBillingOption = $this->denormalizer->denormalize($data['CODBillingOption'], \ShipStream\Ups\Api\Model\CODCODBillingOption::class, 'json', $context);
            unset($data['CODBillingOption']);
        }
        if (\array_key_exists('RemitTo', $data)) {
            $object->remitTo = $this->denormalizer->denormalize($data['RemitTo'], \ShipStream\Ups\Api\Model\CODRemitTo::class, 'json', $context);
            unset($data['RemitTo']);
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
        $normalized = $data->cODValue === null ? null : $this->normalizer->normalize($data->cODValue, 'json', $context);
        $dataArray['CODValue'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->cODPaymentMethod === null ? null : $this->normalizer->normalize($data->cODPaymentMethod, 'json', $context);
        $dataArray['CODPaymentMethod'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        $normalized_2 = $data->cODBillingOption === null ? null : $this->normalizer->normalize($data->cODBillingOption, 'json', $context);
        $dataArray['CODBillingOption'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        $normalized_3 = $data->remitTo === null ? null : $this->normalizer->normalize($data->remitTo, 'json', $context);
        $dataArray['RemitTo'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsCOD::class => false];
    }
}