<?php

namespace Xgrz\InPost\ApiRequests;

use Illuminate\Http\Client\ConnectionException;
use Xgrz\InPost\Exceptions\ShipXConfigurationException;
use Xgrz\InPost\Exceptions\ShipXException;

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
        return $this->deleteCall() === 204;
    }
}
