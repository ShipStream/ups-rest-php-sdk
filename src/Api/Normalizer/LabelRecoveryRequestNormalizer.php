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
class LabelRecoveryRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LabelRecoveryRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LabelRecoveryRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LabelRecoveryRequest();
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
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\LabelRecoveryRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('LabelSpecification', $data)) {
            $object->labelSpecification = $this->denormalizer->denormalize($data['LabelSpecification'], \ShipStream\Ups\Api\Model\LabelRecoveryRequestLabelSpecification::class, 'json', $context);
            unset($data['LabelSpecification']);
        }
        if (\array_key_exists('Translate', $data)) {
            $object->translate = $this->denormalizer->denormalize($data['Translate'], \ShipStream\Ups\Api\Model\LabelRecoveryRequestTranslate::class, 'json', $context);
            unset($data['Translate']);
        }
        if (\array_key_exists('LabelDelivery', $data)) {
            $object->labelDelivery = $this->denormalizer->denormalize($data['LabelDelivery'], \ShipStream\Ups\Api\Model\LabelRecoveryRequestLabelDelivery::class, 'json', $context);
            unset($data['LabelDelivery']);
        }
        if (\array_key_exists('TrackingNumber', $data)) {
            $object->trackingNumber = $data['TrackingNumber'];
            unset($data['TrackingNumber']);
        }
        if (\array_key_exists('MailInnovationsTrackingNumber', $data)) {
            $object->mailInnovationsTrackingNumber = $data['MailInnovationsTrackingNumber'];
            unset($data['MailInnovationsTrackingNumber']);
        }
        if (\array_key_exists('ReferenceValues', $data)) {
            $object->referenceValues = $this->denormalizer->denormalize($data['ReferenceValues'], \ShipStream\Ups\Api\Model\LabelRecoveryRequestReferenceValues::class, 'json', $context);
            unset($data['ReferenceValues']);
        }
        if (\array_key_exists('Locale', $data)) {
            $object->locale = $data['Locale'];
            unset($data['Locale']);
        }
        if (\array_key_exists('UPSPremiumCareForm', $data)) {
            $object->uPSPremiumCareForm = $this->denormalizer->denormalize($data['UPSPremiumCareForm'], \ShipStream\Ups\Api\Model\LabelRecoveryRequestUPSPremiumCareForm::class, 'json', $context);
            unset($data['UPSPremiumCareForm']);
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
        if (array_key_exists('labelSpecification', get_object_vars($data)) && null !== ($data->labelSpecification ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->labelSpecification, 'json', $context);
            $dataArray['LabelSpecification'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('translate', get_object_vars($data)) && null !== ($data->translate ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->translate, 'json', $context);
            $dataArray['Translate'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('labelDelivery', get_object_vars($data)) && null !== ($data->labelDelivery ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->labelDelivery, 'json', $context);
            $dataArray['LabelDelivery'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('trackingNumber', get_object_vars($data)) && null !== ($data->trackingNumber ?? null)) {
            $dataArray['TrackingNumber'] = $data->trackingNumber;
        }
        if (array_key_exists('mailInnovationsTrackingNumber', get_object_vars($data)) && null !== ($data->mailInnovationsTrackingNumber ?? null)) {
            $dataArray['MailInnovationsTrackingNumber'] = $data->mailInnovationsTrackingNumber;
        }
        if (array_key_exists('referenceValues', get_object_vars($data)) && null !== ($data->referenceValues ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->referenceValues, 'json', $context);
            $dataArray['ReferenceValues'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('locale', get_object_vars($data)) && null !== ($data->locale ?? null)) {
            $dataArray['Locale'] = $data->locale;
        }
        if (array_key_exists('uPSPremiumCareForm', get_object_vars($data)) && null !== ($data->uPSPremiumCareForm ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->uPSPremiumCareForm, 'json', $context);
            $dataArray['UPSPremiumCareForm'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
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
        return [\ShipStream\Ups\Api\Model\LabelRecoveryRequest::class => false];
    }
}