<?php

namespace Xgrz\InPost\Actions;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Xgrz\InPost\Exceptions\ShipXShipmentNotFoundException;
use Xgrz\InPost\Exceptions\TrackedShipmentNotFoundException;
use Xgrz\InPost\Facades\InPost;
use Xgrz\InPost\Models\InPostShipmentNumber;

class RebuildShipmentTrackingEventsAction
{
    public static function make(string $shipmentNumber): RebuildShipmentTrackingEventsAction
    {
        return new self($shipmentNumber);
    }

    /**
     * @throws TrackedShipmentNotFoundException
     * @throws \Throwable
     */
    private function __construct(string $shipmentNumber)
    {
        $shipment = InPostShipmentNumber::query()
            ->where('tracking_number', $shipmentNumber)
            ->first();

        if (is_null($shipment)) {
            throw new TrackedShipmentNotFoundException('Shipment not found [' . $shipmentNumber . ']');
        }

        try {
            $tracking = InPost::trackingEvents($shipmentNumber);
            $tracking = collect($tracking)
//                ->map(fn($event) => dd($event))
                ->map(fn($event) => [
                    'status' => $event['status'],
                    'event_date' => $event['datetime'],
                ]);
        } catch (ConnectionException|ShipXShipmentNotFoundException $e) {
            return;
        }

        if ($tracking->isEmpty()) {
            throw new TrackedShipmentNotFoundException('Shipment has no tracking events [' . $shipmentNumber . ']');
        }

        DB::transaction(function() use ($shipment, $tracking) {
            $shipment->tracking()->delete();
            $shipment->tracking()->createMany($tracking->toArray());
        });
    }
}