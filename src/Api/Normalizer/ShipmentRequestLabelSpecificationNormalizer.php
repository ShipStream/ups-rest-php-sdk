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
class ShipmentRequestLabelSpecificationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentRequestLabelSpecification::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentRequestLabelSpecification::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentRequestLabelSpecification();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('LabelImageFormat', $data)) {
            $object->labelImageFormat = $this->denormalizer->denormalize($data['LabelImageFormat'], \ShipStream\Ups\Api\Model\LabelSpecificationLabelImageFormat::class, 'json', $context);
            unset($data['LabelImageFormat']);
        }
        if (\array_key_exists('HTTPUserAgent', $data)) {
            $object->hTTPUserAgent = $data['HTTPUserAgent'];
            unset($data['HTTPUserAgent']);
        }
        if (\array_key_exists('LabelStockSize', $data)) {
            $object->labelStockSize = $this->denormalizer->denormalize($data['LabelStockSize'], \ShipStream\Ups\Api\Model\LabelSpecificationLabelStockSize::class, 'json', $context);
            unset($data['LabelStockSize']);
        }
        if (\array_key_exists('Instruction', $data)) {
            $values = [];
            foreach ($data['Instruction'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\LabelSpecificationInstruction::class, 'json', $context);
            }
            $object->instruction = $values;
            unset($data['Instruction']);
        }
        if (\array_key_exists('CharacterSet', $data)) {
            $object->characterSet = $data['CharacterSet'];
            unset($data['CharacterSet']);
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
        $normalized = $data->labelImageFormat === null ? null : $this->normalizer->normalize($data->labelImageFormat, 'json', $context);
        $dataArray['LabelImageFormat'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('hTTPUserAgent', get_object_vars($data)) && null !== ($data->hTTPUserAgent ?? null)) {
            $dataArray['HTTPUserAgent'] = $data->hTTPUserAgent;
        }
        $normalized_1 = $data->labelStockSize === null ? null : $this->normalizer->normalize($data->labelStockSize, 'json', $context);
        $dataArray['LabelStockSize'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('instruction', get_object_vars($data)) && null !== ($data->instruction ?? null)) {
            $values = [];
            foreach ($data->instruction as $value) {
                $normalized_2 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['Instruction'] = $values;
        }
        if (array_key_exists('characterSet', get_object_vars($data)) && null !== ($data->characterSet ?? null)) {
            $dataArray['CharacterSet'] = $data->characterSet;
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
        return [\ShipStream\Ups\Api\Model\ShipmentRequestLabelSpecification::class => false];
    }
}