<?php

use Illuminate\Support\Facades\Http;
use Xgrz\InPost\Actions\RegisterTrackingEventAction;
use Xgrz\InPost\Exceptions\TrackedShipmentNotFoundException;
use Xgrz\InPost\Facades\InPost;
use Xgrz\InPost\Models\InPostShipmentNumber;
use Xgrz\InPost\Tests\InPostTestCase;

class TrackingEventsTest extends InPostTestCase
{
    public function test_shipment_has_tracking_events()
    {
        (new InPostShipmentNumber())
            ->fill([
                'inpost_ident' => '123456789',
                'tracking_number' => '123456789123456789',
            ])
            ->save();

        InPostShipmentNumber::first()->tracking()->create(['status' => 'confirmed']);

        $this->assertDatabaseHas('inpost_shipment_numbers', [
            'inpost_ident' => '123456789',
            'tracking_number' => '123456789123456789',
        ]);

        $this->assertDatabaseHas('inpost_tracking_events', [
            'tracking_number' => '123456789123456789',
            'status' => 'confirmed',
        ]);
    }

    public function test_register_tracking_event_in_storage()
    {
        (new InPostShipmentNumber())
            ->fill([
                'inpost_ident' => '123456789',
                'tracking_number' => '123456789123456789',
            ])
            ->save();

        $eventTime = now();
        RegisterTrackingEventAction::make('123456789123456789', 'confirmed', $eventTime);
        RegisterTrackingEventAction::make('123456789123456789', 'delivered', $eventTime);

        $this->assertDatabaseHas('inpost_tracking_events', [
            'tracking_number' => '123456789123456789',
            'status' => 'confirmed',
            'event_date' => $eventTime,
        ]);
    }

    public function test_register_tracking_event_in_storage_for_non_existing_shipment()
    {
        $this->expectException(TrackedShipmentNotFoundException::class);

        (new InPostShipmentNumber())
            ->fill([
                'inpost_ident' => '12345678912',
                'tracking_number' => '12345678912345678912',
            ])
            ->save();

        $eventTime = now();
        RegisterTrackingEventAction::make('123456789123456789', 'confirmed', $eventTime);
        RegisterTrackingEventAction::make('123456789123456789', 'delivered', $eventTime);

        $this->assertDatabaseHas('inpost_tracking_events', [
            'tracking_number' => '123456789123456789',
            'status' => 'confirmed',
            'event_date' => $eventTime,
        ]);
    }

    public function test_test()
    {
        Http::fake($this->fakeTrackingResponse());

        InPostShipmentNumber::create([
            'inpost_ident' => '12345678912',
            'tracking_number' => '123456789',
        ]);

        RegisterTrackingEventAction::make('123456789', 'test', now());
        $this->assertDatabaseCount('inpost_tracking_events', 1);

        $events = InPost::trackingEvents('123456789');

        \Xgrz\InPost\Actions\RebuildShipmentTrackingEventsAction::make('123456789');

        $this->assertDatabaseCount('inpost_tracking_events', count($events));
    }
}