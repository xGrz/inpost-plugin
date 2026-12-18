<?php

namespace Xgrz\InPost\ApiRequests;

use Illuminate\Http\Client\ConnectionException;
use Xgrz\InPost\Exceptions\ShipXConfigurationException;
use Xgrz\InPost\Exceptions\ShipXException;
use Xgrz\InPost\Models\InPostShipmentNumber;

class DeleteDispatchOrder extends BaseShipXCall
{
    protected string $endpoint = '/v1/dispatch_orders/:dispatch_order_id';

    /**
     * @throws ShipXException
     * @throws ShipXConfigurationException
     * @throws ConnectionException
     */
    public function delete(string $dispatchOrderId): bool
    {
        $this->setProp('dispatch_order_id', $dispatchOrderId);
        $isDeleted = $this->deleteCall() === 204;

        InPostShipmentNumber::query()
            ->where('dispatch_order_id', $dispatchOrderId)
            ->get()
            ->each(fn(InPostShipmentNumber $shipmentNumber) => $shipmentNumber->update(['dispatch_order_id' => NULL]));

        return $isDeleted;
    }
}
