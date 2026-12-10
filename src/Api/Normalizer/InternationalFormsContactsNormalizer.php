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
class InternationalFormsContactsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\InternationalFormsContacts::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\InternationalFormsContacts::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\InternationalFormsContacts();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ForwardAgent', $data)) {
            $object->forwardAgent = $this->denormalizer->denormalize($data['ForwardAgent'], \ShipStream\Ups\Api\Model\ContactsForwardAgent::class, 'json', $context);
            unset($data['ForwardAgent']);
        }
        if (\array_key_exists('UltimateConsignee', $data)) {
            $object->ultimateConsignee = $this->denormalizer->denormalize($data['UltimateConsignee'], \ShipStream\Ups\Api\Model\ContactsUltimateConsignee::class, 'json', $context);
            unset($data['UltimateConsignee']);
        }
        if (\array_key_exists('IntermediateConsignee', $data)) {
            $object->intermediateConsignee = $this->denormalizer->denormalize($data['IntermediateConsignee'], \ShipStream\Ups\Api\Model\ContactsIntermediateConsignee::class, 'json', $context);
            unset($data['IntermediateConsignee']);
        }
        if (\array_key_exists('Producer', $data)) {
            $object->producer = $this->denormalizer->denormalize($data['Producer'], \ShipStream\Ups\Api\Model\ContactsProducer::class, 'json', $context);
            unset($data['Producer']);
        }
        if (\array_key_exists('SoldTo', $data)) {
            $object->soldTo = $this->denormalizer->denormalize($data['SoldTo'], \ShipStream\Ups\Api\Model\ContactsSoldTo::class, 'json', $context);
            unset($data['SoldTo']);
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
        if (array_key_exists('forwardAgent', get_object_vars($data)) && null !== ($data->forwardAgent ?? null)) {
            $normalized = $this->normalizer->normalize($data->forwardAgent, 'json', $context);
            $dataArray['ForwardAgent'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('ultimateConsignee', get_object_vars($data)) && null !== ($data->ultimateConsignee ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->ultimateConsignee, 'json', $context);
            $dataArray['UltimateConsignee'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('intermediateConsignee', get_object_vars($data)) && null !== ($data->intermediateConsignee ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->intermediateConsignee, 'json', $context);
            $dataArray['IntermediateConsignee'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('producer', get_object_vars($data)) && null !== ($data->producer ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->producer, 'json', $context);
            $dataArray['Producer'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('soldTo', get_object_vars($data)) && null !== ($data->soldTo ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->soldTo, 'json', $context);
            $dataArray['SoldTo'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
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
        return [\ShipStream\Ups\Api\Model\InternationalFormsContacts::class => false];
    }
}