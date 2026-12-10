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
class SubscriptionEventsSubscriptionFileNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\SubscriptionEventsSubscriptionFile::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\SubscriptionEventsSubscriptionFile::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\SubscriptionEventsSubscriptionFile();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('FileName', $data)) {
            $object->fileName = $data['FileName'];
            unset($data['FileName']);
        }
        if (\array_key_exists('StatusType', $data)) {
            $object->statusType = $this->denormalizer->denormalize($data['StatusType'], \ShipStream\Ups\Api\Model\SubscriptionFileStatusType::class, 'json', $context);
            unset($data['StatusType']);
        }
        if (\array_key_exists('Manifest', $data)) {
            $values = [];
            foreach ($data['Manifest'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\SubscriptionFileManifest::class, 'json', $context);
            }
            $object->manifest = $values;
            unset($data['Manifest']);
        }
        if (\array_key_exists('Origin', $data)) {
            $values_1 = [];
            foreach ($data['Origin'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\SubscriptionFileOrigin::class, 'json', $context);
            }
            $object->origin = $values_1;
            unset($data['Origin']);
        }
        if (\array_key_exists('Exception', $data)) {
            $values_2 = [];
            foreach ($data['Exception'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \ShipStream\Ups\Api\Model\SubscriptionFileException::class, 'json', $context);
            }
            $object->exception = $values_2;
            unset($data['Exception']);
        }
        if (\array_key_exists('Delivery', $data)) {
            $values_3 = [];
            foreach ($data['Delivery'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \ShipStream\Ups\Api\Model\SubscriptionFileDelivery::class, 'json', $context);
            }
            $object->delivery = $values_3;
            unset($data['Delivery']);
        }
        if (\array_key_exists('Generic', $data)) {
            $values_4 = [];
            foreach ($data['Generic'] as $value_4) {
                $values_4[] = $this->denormalizer->denormalize($value_4, \ShipStream\Ups\Api\Model\SubscriptionFileGeneric::class, 'json', $context);
            }
            $object->generic = $values_4;
            unset($data['Generic']);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['FileName'] = $data->fileName;
        $normalized = $data->statusType === null ? null : $this->normalizer->normalize($data->statusType, 'json', $context);
        $dataArray['StatusType'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('manifest', get_object_vars($data)) && null !== ($data->manifest ?? null)) {
            $values = [];
            foreach ($data->manifest as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['Manifest'] = $values;
        }
        if (array_key_exists('origin', get_object_vars($data)) && null !== ($data->origin ?? null)) {
            $values_1 = [];
            foreach ($data->origin as $value_1) {
                $normalized_2 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['Origin'] = $values_1;
        }
        if (array_key_exists('exception', get_object_vars($data)) && null !== ($data->exception ?? null)) {
            $values_2 = [];
            foreach ($data->exception as $value_2) {
                $normalized_3 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['Exception'] = $values_2;
        }
        if (array_key_exists('delivery', get_object_vars($data)) && null !== ($data->delivery ?? null)) {
            $values_3 = [];
            foreach ($data->delivery as $value_3) {
                $normalized_4 = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $context);
                $values_3[] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['Delivery'] = $values_3;
        }
        if (array_key_exists('generic', get_object_vars($data)) && null !== ($data->generic ?? null)) {
            $values_4 = [];
            foreach ($data->generic as $value_4) {
                $normalized_5 = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $context);
                $values_4[] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['Generic'] = $values_4;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_5;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\SubscriptionEventsSubscriptionFile::class => false];
    }
}