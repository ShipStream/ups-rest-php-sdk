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
class ResponseErrorNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ResponseError::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ResponseError::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ResponseError();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ErrorSeverity', $data)) {
            $object->errorSeverity = $data['ErrorSeverity'];
            unset($data['ErrorSeverity']);
        }
        if (\array_key_exists('ErrorCode', $data)) {
            $object->errorCode = $data['ErrorCode'];
            unset($data['ErrorCode']);
        }
        if (\array_key_exists('ErrorDescription', $data)) {
            $object->errorDescription = $data['ErrorDescription'];
            unset($data['ErrorDescription']);
        }
        if (\array_key_exists('MinimumRetrySeconds', $data)) {
            $object->minimumRetrySeconds = $data['MinimumRetrySeconds'];
            unset($data['MinimumRetrySeconds']);
        }
        if (\array_key_exists('ErrorLocation', $data)) {
            $values = [];
            foreach ($data['ErrorLocation'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ErrorErrorLocation::class, 'json', $context);
            }
            $object->errorLocation = $values;
            unset($data['ErrorLocation']);
        }
        if (\array_key_exists('ErrorDigest', $data)) {
            $values_1 = [];
            foreach ($data['ErrorDigest'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->errorDigest = $values_1;
            unset($data['ErrorDigest']);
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
        if (array_key_exists('errorSeverity', get_object_vars($data)) && null !== ($data->errorSeverity ?? null)) {
            $dataArray['ErrorSeverity'] = $data->errorSeverity;
        }
        if (array_key_exists('errorCode', get_object_vars($data)) && null !== ($data->errorCode ?? null)) {
            $dataArray['ErrorCode'] = $data->errorCode;
        }
        if (array_key_exists('errorDescription', get_object_vars($data)) && null !== ($data->errorDescription ?? null)) {
            $dataArray['ErrorDescription'] = $data->errorDescription;
        }
        if (array_key_exists('minimumRetrySeconds', get_object_vars($data)) && null !== ($data->minimumRetrySeconds ?? null)) {
            $dataArray['MinimumRetrySeconds'] = $data->minimumRetrySeconds;
        }
        $values = null;
        if (null !== $data->errorLocation) {
            $values = [];
            foreach ($data->errorLocation as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['ErrorLocation'] = $values;
        if (array_key_exists('errorDigest', get_object_vars($data)) && null !== ($data->errorDigest ?? null)) {
            $values_1 = [];
            foreach ($data->errorDigest as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['ErrorDigest'] = $values_1;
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
        return [\ShipStream\Ups\Api\Model\ResponseError::class => false];
    }
}