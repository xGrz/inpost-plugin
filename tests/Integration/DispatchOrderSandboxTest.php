<?php

namespace Xgrz\InPost\Tests\Integration;

use Xgrz\InPost\ApiRequests\CreateDispatchOrder;
use Xgrz\InPost\ApiRequests\DeleteDispatchOrder;
use Xgrz\InPost\ApiRequests\DispatchOrderList;
use Xgrz\InPost\ApiRequests\ListShipment;
use Xgrz\InPost\DTOs\DispatchOrder;
use Xgrz\InPost\Tests\InPostTestCase;

class DispatchOrderSandboxTest extends InPostTestCase
{


    public function test_get_shipments_list()
    {
        $response = collect((new ListShipment)->get());
        $inpostId = $response->first()['id'];

        $dispatchOrder = (new DispatchOrder())
            ->address('Sęczkowa', '96A', 'Warszawa', '03-986')
            ->setInpostShipmentId($inpostId)
            ->officeHours('12:00-16:00')
            ->email('test@example.com')
            ->phone('500500500')
            ->comment('Proszę o możliwie szybki odbiór');

        $create = (new CreateDispatchOrder())->post($dispatchOrder);

        dump(
            $dispatchOrder->toPayload(),
            $create
        );
    }

    public function test_list_dispatch_orders()
    {
        $listing = collect((new DispatchOrderList())->get()['items']);
        if ($listing->isEmpty()) {
            return;
        }
        sleep(5);
        $orderId = $listing->first()['id'];
        if ($orderId) {
            (new DeleteDispatchOrder())->delete($orderId);
        }
        sleep(5);
        $listing2 = collect((new DispatchOrderList())->get()['items']);
        dump($listing, $listing2);
    }


}
