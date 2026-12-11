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
class XAVResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\XAVResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\XAVResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\XAVResponse();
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
            $object->response = $this->denormalizer->denormalize($data['Response'], \ShipStream\Ups\Api\Model\XAVResponseResponse::class, 'json', $context);
            unset($data['Response']);
        }
        if (\array_key_exists('ValidAddressIndicator', $data) && $data['ValidAddressIndicator'] !== null) {
            $object->validAddressIndicator = $data['ValidAddressIndicator'];
            unset($data['ValidAddressIndicator']);
        }
        elseif (\array_key_exists('ValidAddressIndicator', $data)) {
            $object->validAddressIndicator = null;
            unset($data['ValidAddressIndicator']);
        }
        if (\array_key_exists('AmbiguousAddressIndicator', $data) && $data['AmbiguousAddressIndicator'] !== null) {
            $object->ambiguousAddressIndicator = $data['AmbiguousAddressIndicator'];
            unset($data['AmbiguousAddressIndicator']);
        }
        elseif (\array_key_exists('AmbiguousAddressIndicator', $data)) {
            $object->ambiguousAddressIndicator = null;
            unset($data['AmbiguousAddressIndicator']);
        }
        if (\array_key_exists('NoCandidatesIndicator', $data) && $data['NoCandidatesIndicator'] !== null) {
            $object->noCandidatesIndicator = $data['NoCandidatesIndicator'];
            unset($data['NoCandidatesIndicator']);
        }
        elseif (\array_key_exists('NoCandidatesIndicator', $data)) {
            $object->noCandidatesIndicator = null;
            unset($data['NoCandidatesIndicator']);
        }
        if (\array_key_exists('AddressClassification', $data) && $data['AddressClassification'] !== null) {
            $object->addressClassification = $this->denormalizer->denormalize($data['AddressClassification'], \ShipStream\Ups\Api\Model\XAVResponseAddressClassification::class, 'json', $context);
            unset($data['AddressClassification']);
        }
        elseif (\array_key_exists('AddressClassification', $data)) {
            $object->addressClassification = null;
            unset($data['AddressClassification']);
        }
        if (\array_key_exists('Candidate', $data) && $data['Candidate'] !== null) {
            $values = [];
            foreach ($data['Candidate'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\XAVResponseCandidate::class, 'json', $context);
            }
            $object->candidate = $values;
            unset($data['Candidate']);
        }
        elseif (\array_key_exists('Candidate', $data)) {
            $object->candidate = null;
            unset($data['Candidate']);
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
        $normalized = $data->response === null ? null : $this->normalizer->normalize($data->response, 'json', $context);
        $dataArray['Response'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('validAddressIndicator', get_object_vars($data)) && null !== ($data->validAddressIndicator ?? null)) {
            $dataArray['ValidAddressIndicator'] = $data->validAddressIndicator;
        }
        if (array_key_exists('ambiguousAddressIndicator', get_object_vars($data)) && null !== ($data->ambiguousAddressIndicator ?? null)) {
            $dataArray['AmbiguousAddressIndicator'] = $data->ambiguousAddressIndicator;
        }
        if (array_key_exists('noCandidatesIndicator', get_object_vars($data)) && null !== ($data->noCandidatesIndicator ?? null)) {
            $dataArray['NoCandidatesIndicator'] = $data->noCandidatesIndicator;
        }
        if (array_key_exists('addressClassification', get_object_vars($data)) && null !== ($data->addressClassification ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->addressClassification, 'json', $context);
            $dataArray['AddressClassification'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('candidate', get_object_vars($data)) && null !== ($data->candidate ?? null)) {
            $values = [];
            foreach ($data->candidate as $value) {
                $normalized_2 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['Candidate'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\XAVResponse::class => false];
    }
}