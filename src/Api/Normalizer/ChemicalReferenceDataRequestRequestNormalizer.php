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
class ChemicalReferenceDataRequestRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ChemicalReferenceDataRequestRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ChemicalReferenceDataRequestRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ChemicalReferenceDataRequestRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('RequestOption', $data)) {
            $values = [];
            foreach ($data['RequestOption'] as $value) {
                $values[] = $value;
            }
            $object->requestOption = $values;
            unset($data['RequestOption']);
        }
        if (\array_key_exists('SubVersion', $data)) {
            $object->subVersion = $data['SubVersion'];
            unset($data['SubVersion']);
        }
        if (\array_key_exists('TransactionReference', $data)) {
            $object->transactionReference = $this->denormalizer->denormalize($data['TransactionReference'], \ShipStream\Ups\Api\Model\RequestTransactionReference::class, 'json', $context);
            unset($data['TransactionReference']);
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
        if (array_key_exists('requestOption', get_object_vars($data)) && null !== ($data->requestOption ?? null)) {
            $values = [];
            foreach ($data->requestOption as $value) {
                $values[] = $value;
            }
            $dataArray['RequestOption'] = $values;
        }
        if (array_key_exists('subVersion', get_object_vars($data)) && null !== ($data->subVersion ?? null)) {
            $dataArray['SubVersion'] = $data->subVersion;
        }
        if (array_key_exists('transactionReference', get_object_vars($data)) && null !== ($data->transactionReference ?? null)) {
            $normalized = $this->normalizer->normalize($data->transactionReference, 'json', $context);
            $dataArray['TransactionReference'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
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
        return [\ShipStream\Ups\Api\Model\ChemicalReferenceDataRequestRequest::class => false];
    }
}