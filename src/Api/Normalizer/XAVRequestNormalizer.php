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
class XAVRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\XAVRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\XAVRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\XAVRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Request', $data)) {
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\XAVRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('RegionalRequestIndicator', $data)) {
            $object->regionalRequestIndicator = $data['RegionalRequestIndicator'];
            unset($data['RegionalRequestIndicator']);
        }
        if (\array_key_exists('MaximumCandidateListSize', $data)) {
            $object->maximumCandidateListSize = $data['MaximumCandidateListSize'];
            unset($data['MaximumCandidateListSize']);
        }
        if (\array_key_exists('AddressKeyFormat', $data)) {
            $values = [];
            foreach ($data['AddressKeyFormat'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\XAVRequestAddressKeyFormat::class, 'json', $context);
            }
            $object->addressKeyFormat = $values;
            unset($data['AddressKeyFormat']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $normalized = $data->request === null ? null : $this->normalizer->normalize($data->request, 'json', $context);
        $dataArray['Request'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('regionalRequestIndicator', get_object_vars($data)) && null !== ($data->regionalRequestIndicator ?? null)) {
            $dataArray['RegionalRequestIndicator'] = $data->regionalRequestIndicator;
        }
        if (array_key_exists('maximumCandidateListSize', get_object_vars($data)) && null !== ($data->maximumCandidateListSize ?? null)) {
            $dataArray['MaximumCandidateListSize'] = $data->maximumCandidateListSize;
        }
        $values = null;
        if (null !== $data->addressKeyFormat) {
            $values = [];
            foreach ($data->addressKeyFormat as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
        }
        $dataArray['AddressKeyFormat'] = $values;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\XAVRequest::class => false];
    }
}