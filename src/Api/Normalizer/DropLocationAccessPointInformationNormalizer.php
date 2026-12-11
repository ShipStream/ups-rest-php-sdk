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
class DropLocationAccessPointInformationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\DropLocationAccessPointInformation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\DropLocationAccessPointInformation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\DropLocationAccessPointInformation();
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
        if (\array_key_exists('ImageURL', $data)) {
            $object->imageURL = $data['ImageURL'];
            unset($data['ImageURL']);
        }
        if (\array_key_exists('BusinessClassificationList', $data)) {
            $object->businessClassificationList = $this->denormalizer->denormalize($data['BusinessClassificationList'], \ShipStream\Ups\Api\Model\AccessPointInformationBusinessClassificationList::class, 'json', $context);
            unset($data['BusinessClassificationList']);
        }
        if (\array_key_exists('AccessPointStatus', $data)) {
            $object->accessPointStatus = $this->denormalizer->denormalize($data['AccessPointStatus'], \ShipStream\Ups\Api\Model\AccessPointInformationAccessPointStatus::class, 'json', $context);
            unset($data['AccessPointStatus']);
        }
        if (\array_key_exists('FacilitySLIC', $data)) {
            $object->facilitySLIC = $data['FacilitySLIC'];
            unset($data['FacilitySLIC']);
        }
        if (\array_key_exists('PrivateNetworkList', $data)) {
            $object->privateNetworkList = $this->denormalizer->denormalize($data['PrivateNetworkList'], \ShipStream\Ups\Api\Model\AccessPointInformationPrivateNetworkList::class, 'json', $context);
            unset($data['PrivateNetworkList']);
        }
        if (\array_key_exists('Availability', $data)) {
            $object->availability = $this->denormalizer->denormalize($data['Availability'], \ShipStream\Ups\Api\Model\AccessPointInformationAvailability::class, 'json', $context);
            unset($data['Availability']);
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
        if (array_key_exists('imageURL', get_object_vars($data)) && null !== ($data->imageURL ?? null)) {
            $dataArray['ImageURL'] = $data->imageURL;
        }
        if (array_key_exists('businessClassificationList', get_object_vars($data)) && null !== ($data->businessClassificationList ?? null)) {
            $normalized = $this->normalizer->normalize($data->businessClassificationList, 'json', $context);
            $dataArray['BusinessClassificationList'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('accessPointStatus', get_object_vars($data)) && null !== ($data->accessPointStatus ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->accessPointStatus, 'json', $context);
            $dataArray['AccessPointStatus'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('facilitySLIC', get_object_vars($data)) && null !== ($data->facilitySLIC ?? null)) {
            $dataArray['FacilitySLIC'] = $data->facilitySLIC;
        }
        if (array_key_exists('privateNetworkList', get_object_vars($data)) && null !== ($data->privateNetworkList ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->privateNetworkList, 'json', $context);
            $dataArray['PrivateNetworkList'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('availability', get_object_vars($data)) && null !== ($data->availability ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->availability, 'json', $context);
            $dataArray['Availability'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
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
        return [\ShipStream\Ups\Api\Model\DropLocationAccessPointInformation::class => false];
    }
}