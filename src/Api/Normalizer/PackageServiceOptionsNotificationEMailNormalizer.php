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
class PackageServiceOptionsNotificationEMailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PackageServiceOptionsNotificationEMail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PackageServiceOptionsNotificationEMail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PackageServiceOptionsNotificationEMail();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Subject', $data)) {
            $object->subject = $data['Subject'];
            unset($data['Subject']);
        }
        if (\array_key_exists('SubjectCode', $data)) {
            $object->subjectCode = $data['SubjectCode'];
            unset($data['SubjectCode']);
        }
        if (\array_key_exists('EMailAddress', $data)) {
            $values = [];
            foreach ($data['EMailAddress'] as $value) {
                $values[] = $value;
            }
            $object->eMailAddress = $values;
            unset($data['EMailAddress']);
        }
        if (\array_key_exists('UndeliverableEMailAddress', $data)) {
            $object->undeliverableEMailAddress = $data['UndeliverableEMailAddress'];
            unset($data['UndeliverableEMailAddress']);
        }
        if (\array_key_exists('FromEMailAddress', $data)) {
            $object->fromEMailAddress = $data['FromEMailAddress'];
            unset($data['FromEMailAddress']);
        }
        if (\array_key_exists('FromName', $data)) {
            $object->fromName = $data['FromName'];
            unset($data['FromName']);
        }
        if (\array_key_exists('Memo', $data)) {
            $object->memo = $data['Memo'];
            unset($data['Memo']);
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
        if (array_key_exists('subject', get_object_vars($data)) && null !== ($data->subject ?? null)) {
            $dataArray['Subject'] = $data->subject;
        }
        if (array_key_exists('subjectCode', get_object_vars($data)) && null !== ($data->subjectCode ?? null)) {
            $dataArray['SubjectCode'] = $data->subjectCode;
        }
        $values = null;
        if (null !== $data->eMailAddress) {
            $values = [];
            foreach ($data->eMailAddress as $value) {
                $values[] = $value;
            }
        }
        $dataArray['EMailAddress'] = $values;
        if (array_key_exists('undeliverableEMailAddress', get_object_vars($data)) && null !== ($data->undeliverableEMailAddress ?? null)) {
            $dataArray['UndeliverableEMailAddress'] = $data->undeliverableEMailAddress;
        }
        if (array_key_exists('fromEMailAddress', get_object_vars($data)) && null !== ($data->fromEMailAddress ?? null)) {
            $dataArray['FromEMailAddress'] = $data->fromEMailAddress;
        }
        if (array_key_exists('fromName', get_object_vars($data)) && null !== ($data->fromName ?? null)) {
            $dataArray['FromName'] = $data->fromName;
        }
        if (array_key_exists('memo', get_object_vars($data)) && null !== ($data->memo ?? null)) {
            $dataArray['Memo'] = $data->memo;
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
        return [\ShipStream\Ups\Api\Model\PackageServiceOptionsNotificationEMail::class => false];
    }
}