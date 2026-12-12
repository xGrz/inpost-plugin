<?php

namespace Xgrz\InPost\Tests\InPostApi;

use Illuminate\Support\Facades\Http;
use Xgrz\InPost\ApiRequests\CreateDispatchOrder;
use Xgrz\InPost\ApiRequests\DeleteDispatchOrder;
use Xgrz\InPost\ApiRequests\DispatchOrderList;
use Xgrz\InPost\DTOs\DispatchOrder;
use Xgrz\InPost\Tests\InPostTestCase;

class DispatchOrderTest extends InpostTestCase
{
    public function test_get_dispatch_order_list()
    {
        Http::fake($this->fakeDispatchOrderListResponse());
        $response = (new DispatchOrderList())->get();

        $this->assertArrayHasKey('count', $response);
        $this->assertIsInt($response['count']);

        $this->assertArrayHasKey('page', $response);
        $this->assertIsInt($response['page']);

        $this->assertArrayHasKey('pages', $response);
        $this->assertIsInt($response['pages']);
        $this->assertGreaterThan(0, $response['pages']);

        $this->assertArrayHasKey('items', $response);
    }

    public function test_dispatch_point_payload()
    {
        $order = new DispatchOrder();

        $order
            ->setInpostShipmentId('123')
            ->address('Street', '123', 'City', '12-345')
            ->name('John Doe')
            ->email('test@example.com')
            ->phone('1234567890');

        $this->assertIsArray($order->toPayload()['shipments']);
        $this->assertGreaterThan(0, count($order->toPayload()['shipments']));
        $this->assertIsArray($order->toPayload()['address']);
        $this->assertEquals('Street', $order->toPayload()['address']['street']);
        $this->assertEquals('123', $order->toPayload()['address']['building_number']);
        $this->assertEquals('City', $order->toPayload()['address']['city']);
        $this->assertEquals('12-345', $order->toPayload()['address']['post_code']);
        $this->assertEquals('PL', $order->toPayload()['address']['country_code']);
        $this->assertEquals('John Doe', $order->toPayload()['name']);
        $this->assertEquals('1234567890', $order->toPayload()['phone']);
        $this->assertEquals('test@example.com', $order->toPayload()['email']);
        $this->assertEquals('John Doe', $order->toPayload()['name']);
    }

    public function test_send_dispatch_order()
    {
        Http::fake($this->fakeCreateDispatchOrderResponse());

        $order = (new DispatchOrder())
            ->setInpostShipmentId('123')
            ->address('Street', '123', 'City', '12-345')
            ->name('John Doe')
            ->email('test@example.com')
            ->phone('1234567890');

        (new CreateDispatchOrder())->post($order);

        Http::assertSent(fn($request) => $request->url() === 'https://sandbox-api-shipx-pl.easypack24.net/v1/organizations/1916/dispatch_orders');
        Http::assertSent(fn($request) => $request->method() === 'POST');
        Http::assertSent(fn($request) => $request->hasHeader('Authorization', 'Bearer INPOST-TOKEN'));
        Http::assertSent(fn($request) => $request->hasHeader('Accept', 'application/json'));
        Http::assertSent(fn($request) => $request->hasHeader('Content-Type', 'application/json'));
        Http::assertSent(fn($request) => $request->hasHeader('Accept-Language', 'pl-PL'));
    }

    public function test_delete_dispatch_order()
    {
        Http::fake(['*' => Http::response(['ok' => true], 200)]);
        (new DeleteDispatchOrder())->delete('123');

        Http::assertSent(fn($request) => $request->url() === 'https://sandbox-api-shipx-pl.easypack24.net/v1/dispatch_orders/123');
        Http::assertSent(fn($request) => $request->method() === 'DELETE');
        Http::assertSent(fn($request) => $request->hasHeader('Authorization', 'Bearer INPOST-TOKEN'));
        Http::assertSent(fn($request) => $request->hasHeader('Accept', 'application/json'));
        Http::assertSent(fn($request) => $request->hasHeader('Accept-Language', 'pl-PL'));
    }
}
