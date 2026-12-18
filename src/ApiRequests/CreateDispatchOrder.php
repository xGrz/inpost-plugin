<?php

namespace Xgrz\InPost\ApiRequests;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;
use Xgrz\InPost\DTOs\DispatchOrder;
use Xgrz\InPost\Exceptions\ShipXConfigurationException;
use Xgrz\InPost\Exceptions\ShipXException;
use Xgrz\InPost\Models\InPostShipmentNumber;

class CreateDispatchOrder extends BaseShipXCall
{
    protected string $endpoint = '/v1/organizations/:id/dispatch_orders';

    /**
     * @throws ShipXException
     * @throws ShipXConfigurationException
     * @throws ConnectionException
     */
    public function post(DispatchOrder $dispatchOrder)
    {
        $this->payload = $dispatchOrder->toPayload();
        $inPostResponse = $this->postCall();

        if (array_key_exists('error', $inPostResponse)) {
            if (array_key_exists('details', $inPostResponse)) {
                $message = collect($inPostResponse['details'])
                    ->map(fn($message, $key) => $key . ':' . is_string($message) ? $message : join(',', $message))
                    ->dot()
                    ->implode(', ');
            } else {
                $message = $inPostResponse['error'];
            }

            Log::error('InPost dispatch order error. [' . $inPostResponse['error'] . ']', $inPostResponse);
            throw new ShipXException('InPost dispatch order error: ' . $message);
        }

        if (empty($inPostResponse['shipments'])) {
            return $inPostResponse;
        }

        $affectedShipments = collect($inPostResponse['shipments'])
            ->map(fn($shipment) => $shipment['tracking_number']);

        InPostShipmentNumber::whereIn('tracking_number', $affectedShipments)
            ->update(['dispatch_order_id' => $inPostResponse['id']]);

        return $inPostResponse;
    }
}
