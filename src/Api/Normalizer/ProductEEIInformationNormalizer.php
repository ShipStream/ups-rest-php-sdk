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
class ProductEEIInformationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ProductEEIInformation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ProductEEIInformation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ProductEEIInformation();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ExportInformation', $data)) {
            $object->exportInformation = $data['ExportInformation'];
            unset($data['ExportInformation']);
        }
        if (\array_key_exists('License', $data)) {
            $object->license = $this->denormalizer->denormalize($data['License'], \ShipStream\Ups\Api\Model\EEIInformationLicense::class, 'json', $context);
            unset($data['License']);
        }
        if (\array_key_exists('DDTCInformation', $data)) {
            $object->dDTCInformation = $this->denormalizer->denormalize($data['DDTCInformation'], \ShipStream\Ups\Api\Model\EEIInformationDDTCInformation::class, 'json', $context);
            unset($data['DDTCInformation']);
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
        if (array_key_exists('exportInformation', get_object_vars($data)) && null !== ($data->exportInformation ?? null)) {
            $dataArray['ExportInformation'] = $data->exportInformation;
        }
        if (array_key_exists('license', get_object_vars($data)) && null !== ($data->license ?? null)) {
            $normalized = $this->normalizer->normalize($data->license, 'json', $context);
            $dataArray['License'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('dDTCInformation', get_object_vars($data)) && null !== ($data->dDTCInformation ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->dDTCInformation, 'json', $context);
            $dataArray['DDTCInformation'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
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
        return [\ShipStream\Ups\Api\Model\ProductEEIInformation::class => false];
    }
}