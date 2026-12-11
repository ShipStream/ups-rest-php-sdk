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
class ShipmentRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentRequest();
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
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\ShipmentRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('Shipment', $data)) {
            $object->shipment = $this->denormalizer->denormalize($data['Shipment'], \ShipStream\Ups\Api\Model\ShipmentRequestShipment::class, 'json', $context);
            unset($data['Shipment']);
        }
        if (\array_key_exists('LabelSpecification', $data)) {
            $object->labelSpecification = $this->denormalizer->denormalize($data['LabelSpecification'], \ShipStream\Ups\Api\Model\ShipmentRequestLabelSpecification::class, 'json', $context);
            unset($data['LabelSpecification']);
        }
        if (\array_key_exists('ReceiptSpecification', $data)) {
            $object->receiptSpecification = $this->denormalizer->denormalize($data['ReceiptSpecification'], \ShipStream\Ups\Api\Model\ShipmentRequestReceiptSpecification::class, 'json', $context);
            unset($data['ReceiptSpecification']);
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
        $normalized = $data->request === null ? null : $this->normalizer->normalize($data->request, 'json', $context);
        $dataArray['Request'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->shipment === null ? null : $this->normalizer->normalize($data->shipment, 'json', $context);
        $dataArray['Shipment'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('labelSpecification', get_object_vars($data)) && null !== ($data->labelSpecification ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->labelSpecification, 'json', $context);
            $dataArray['LabelSpecification'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('receiptSpecification', get_object_vars($data)) && null !== ($data->receiptSpecification ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->receiptSpecification, 'json', $context);
            $dataArray['ReceiptSpecification'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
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
        return [\ShipStream\Ups\Api\Model\ShipmentRequest::class => false];
    }
}