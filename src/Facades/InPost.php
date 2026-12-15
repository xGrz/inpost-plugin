<?php

namespace Xgrz\InPost\Facades;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Xgrz\InPost\Actions\RebuildShipmentTrackingEventsAction;
use Xgrz\InPost\ApiRequests\CostCenter;
use Xgrz\InPost\ApiRequests\DeleteDispatchOrder;
use Xgrz\InPost\ApiRequests\DispatchOrderList;
use Xgrz\InPost\ApiRequests\Label;
use Xgrz\InPost\ApiRequests\Organization;
use Xgrz\InPost\ApiRequests\Points;
use Xgrz\InPost\ApiRequests\SendingMethods;
use Xgrz\InPost\ApiRequests\Services;
use Xgrz\InPost\ApiRequests\Statuses;
use Xgrz\InPost\ApiRequests\Tracking;
use Xgrz\InPost\DTOs\DispatchOrder;
use Xgrz\InPost\DTOs\Point;
use Xgrz\InPost\Enums\InPostParcelLocker;
use Xgrz\InPost\Enums\StatusType;
use Xgrz\InPost\Exceptions\ShipXConfigurationException;
use Xgrz\InPost\Exceptions\ShipXException;
use Xgrz\InPost\Exceptions\ShipXShipmentNotFoundException;

class InPost
{
    public static function organization()
    {
        return (new Organization)->get();
    }

    public static function statuses()
    {
        return cache()
            ->remember(
                config('inpost.cache.statuses.key', 'inpost-statuses'),
                config('inpost.cache.statuses.ttl', 60),
                fn() => collect((new Statuses)->get())
            );
    }

    public static function getStatusDescription(string $statusName): ?array
    {
        return self::statuses()->keyBy('name')->get($statusName);
    }

    public static function services(): Collection
    {
        return cache()
            ->remember(
                'inpost:services',
                now()->endOfDay(),
                fn() => collect((new Services)->get() ?? [])->keyBy('id')
            );
    }

    public static function extraService(string $serviceName): Collection
    {
        return collect(self::services()->get($serviceName)['additional_services'] ?? [])->keyBy('id');
    }

    public static function hasExtraService(string $serviceName, string $extraServiceName): bool
    {
        return self::extraService($serviceName)->has($extraServiceName);
    }


    public static function costCenters(): CostCenter
    {
        return (new CostCenter);
    }

    /**
     * @throws ConnectionException
     */
    public static function label(string $inPostShipmentId): string
    {
        return (new Label())->get($inPostShipmentId);
    }

    public static function parcelLockerTemplates(): Collection
    {
        return InPostParcelLocker::optionsForLocker();
    }

    public static function parcelAddressTemplates(): Collection
    {
        return InPostParcelLocker::optionsForAddress();
    }

    /**
     * @throws ShipXShipmentNotFoundException
     * @throws ConnectionException
     */
    public static function trackingInfo(string $trackingNumber)
    {
        return (new Tracking)->get($trackingNumber);
    }

    /**
     * @throws ShipXShipmentNotFoundException
     * @throws ConnectionException
     */
    public static function trackingEvents(string $trackingNumber)
    {
        return (new Tracking)->get($trackingNumber)['tracking'] ?? [];
    }

    public static function sendingMethods()
    {
        return (new SendingMethods())->get();
    }

    public static function points(array $search = [])
    {
        return (new Points())->get($search);
    }

    public static function point(string $pointId): ?Point
    {
        $point = (new Points())->get(['name' => $pointId, 'fields' => ['name', 'display_name', 'type', 'status', 'address', 'location_247']]);
        return $point ? new Point($point) : NULL;
    }

    public static function pointInfo(?string $pointId): ?array
    {
        if (! $pointId) return NULL;
        $point = (new Points())->get(['name' => $pointId])['items'][0] ?? NULL;
        if (! $point) return NULL;
        return [
            'name' => $point['name'],
            'image' => $point['image_url'],
            'description' => $point['location_description'],
            'is247' => $point['opening_hours'] === '24/7',
            'street' => $point['address']['line1'],
            'city' => $point['address']['line2'],
            'isLocker' => ! in_array('pop', $point['type']) && ! in_array('pok', $point['type']),
        ];
    }

    public static function rebuildTracking(string $trackingNumber): void
    {
        RebuildShipmentTrackingEventsAction::make($trackingNumber);
    }

    public static function dispatchOrder(): DispatchOrder
    {
        return new DispatchOrder();
    }

    /**
     * @throws ShipXException
     * @throws ConnectionException
     * @throws ShipXConfigurationException
     */
    public static function deleteDispatchOrder(string $dispatchOrderId)
    {
        return (new DeleteDispatchOrder())->delete($dispatchOrderId);
    }

    /**
     * @throws ShipXException
     * @throws ShipXConfigurationException
     * @throws ConnectionException
     */
    public static function dispatchOrderList(): array
    {
        return (new DispatchOrderList())->get();
    }

    public static function statusType(string $statusCode): string
    {
        return StatusType::fromStatus($statusCode)->eventType();
    }

    public static function status(string $statusCode): StatusType
    {
        return StatusType::fromStatus($statusCode);
    }
}
