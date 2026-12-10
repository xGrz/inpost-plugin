<?php

namespace Xgrz\InPost\Actions;

use Carbon\CarbonInterface;
use Xgrz\InPost\Exceptions\TrackedShipmentNotFoundException;
use Xgrz\InPost\Models\InPostShipmentNumber;

class RegisterTrackingEventAction
{
    /**
     * @throws TrackedShipmentNotFoundException
     */
    public static function make(string $trackingNumber, string $status, ?CarbonInterface $date = NULL): RegisterTrackingEventAction
    {
        return new self($trackingNumber, $status, $date);
    }

    /**
     * @throws TrackedShipmentNotFoundException
     */
    private function __construct(string $trackingNumber, string $status, ?CarbonInterface $date)
    {
        $shipment = InpostShipmentNumber::query()
            ->with('tracking')
            ->where('tracking_number', $trackingNumber)
            ->first();

        if (! $shipment) {
            throw new TrackedShipmentNotFoundException('Shipment not found [' . $trackingNumber . ']');
        }

        $shipment->tracking()
            ->create([
                'event_date' => $date ?? now(),
                'status' => $status,
            ]);
    }
}