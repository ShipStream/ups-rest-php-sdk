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
class LocationSearchCriteriaAccessPointSearchNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LocationSearchCriteriaAccessPointSearch::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LocationSearchCriteriaAccessPointSearch::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LocationSearchCriteriaAccessPointSearch();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('PublicAccessPointID', $data)) {
            $object->publicAccessPointID = $data['PublicAccessPointID'];
            unset($data['PublicAccessPointID']);
        }
        if (\array_key_exists('AccessPointStatus', $data)) {
            $object->accessPointStatus = $data['AccessPointStatus'];
            unset($data['AccessPointStatus']);
        }
        if (\array_key_exists('AccountNumber', $data)) {
            $object->accountNumber = $data['AccountNumber'];
            unset($data['AccountNumber']);
        }
        if (\array_key_exists('IncludeCriteria', $data)) {
            $object->includeCriteria = $this->denormalizer->denormalize($data['IncludeCriteria'], \ShipStream\Ups\Api\Model\AccessPointSearchIncludeCriteria::class, 'json', $context);
            unset($data['IncludeCriteria']);
        }
        if (\array_key_exists('ExcludeFromResult', $data)) {
            $object->excludeFromResult = $this->denormalizer->denormalize($data['ExcludeFromResult'], \ShipStream\Ups\Api\Model\AccessPointSearchExcludeFromResult::class, 'json', $context);
            unset($data['ExcludeFromResult']);
        }
        if (\array_key_exists('ExactMatchIndicator', $data)) {
            $object->exactMatchIndicator = $data['ExactMatchIndicator'];
            unset($data['ExactMatchIndicator']);
        }
        if (\array_key_exists('ExistIndicator', $data)) {
            $object->existIndicator = $data['ExistIndicator'];
            unset($data['ExistIndicator']);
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
        if (array_key_exists('publicAccessPointID', get_object_vars($data)) && null !== ($data->publicAccessPointID ?? null)) {
            $dataArray['PublicAccessPointID'] = $data->publicAccessPointID;
        }
        if (array_key_exists('accessPointStatus', get_object_vars($data)) && null !== ($data->accessPointStatus ?? null)) {
            $dataArray['AccessPointStatus'] = $data->accessPointStatus;
        }
        if (array_key_exists('accountNumber', get_object_vars($data)) && null !== ($data->accountNumber ?? null)) {
            $dataArray['AccountNumber'] = $data->accountNumber;
        }
        if (array_key_exists('includeCriteria', get_object_vars($data)) && null !== ($data->includeCriteria ?? null)) {
            $normalized = $this->normalizer->normalize($data->includeCriteria, 'json', $context);
            $dataArray['IncludeCriteria'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('excludeFromResult', get_object_vars($data)) && null !== ($data->excludeFromResult ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->excludeFromResult, 'json', $context);
            $dataArray['ExcludeFromResult'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('exactMatchIndicator', get_object_vars($data)) && null !== ($data->exactMatchIndicator ?? null)) {
            $dataArray['ExactMatchIndicator'] = $data->exactMatchIndicator;
        }
        if (array_key_exists('existIndicator', get_object_vars($data)) && null !== ($data->existIndicator ?? null)) {
            $dataArray['ExistIndicator'] = $data->existIndicator;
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
        return [\ShipStream\Ups\Api\Model\LocationSearchCriteriaAccessPointSearch::class => false];
    }
}