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
class ShipmentServiceOptionsNotificationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentServiceOptionsNotification::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentServiceOptionsNotification::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentServiceOptionsNotification();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('NotificationCode', $data)) {
            $object->notificationCode = $data['NotificationCode'];
            unset($data['NotificationCode']);
        }
        if (\array_key_exists('EMail', $data)) {
            $object->eMail = $this->denormalizer->denormalize($data['EMail'], \ShipStream\Ups\Api\Model\NotificationEMail::class, 'json', $context);
            unset($data['EMail']);
        }
        if (\array_key_exists('VoiceMessage', $data)) {
            $object->voiceMessage = $this->denormalizer->denormalize($data['VoiceMessage'], \ShipStream\Ups\Api\Model\NotificationVoiceMessage::class, 'json', $context);
            unset($data['VoiceMessage']);
        }
        if (\array_key_exists('TextMessage', $data)) {
            $object->textMessage = $this->denormalizer->denormalize($data['TextMessage'], \ShipStream\Ups\Api\Model\NotificationTextMessage::class, 'json', $context);
            unset($data['TextMessage']);
        }
        if (\array_key_exists('Locale', $data)) {
            $object->locale = $this->denormalizer->denormalize($data['Locale'], \ShipStream\Ups\Api\Model\NotificationLocale::class, 'json', $context);
            unset($data['Locale']);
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
        $dataArray['NotificationCode'] = $data->notificationCode;
        $normalized = $data->eMail === null ? null : $this->normalizer->normalize($data->eMail, 'json', $context);
        $dataArray['EMail'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('voiceMessage', get_object_vars($data)) && null !== ($data->voiceMessage ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->voiceMessage, 'json', $context);
            $dataArray['VoiceMessage'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('textMessage', get_object_vars($data)) && null !== ($data->textMessage ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->textMessage, 'json', $context);
            $dataArray['TextMessage'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('locale', get_object_vars($data)) && null !== ($data->locale ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->locale, 'json', $context);
            $dataArray['Locale'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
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
        return [\ShipStream\Ups\Api\Model\ShipmentServiceOptionsNotification::class => false];
    }
}