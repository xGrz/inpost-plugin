<?php

namespace Xgrz\InPost\ApiRequests;

use Illuminate\Http\Client\ConnectionException;
use Xgrz\InPost\Exceptions\ShipXConfigurationException;
use Xgrz\InPost\Exceptions\ShipXException;

class DispatchOrderList extends BaseShipXCall
{
    protected string $endpoint = '/v1/organizations/:id/dispatch_orders';

    /**
     * @throws ShipXException
     * @throws ShipXConfigurationException
     * @throws ConnectionException
     */
    public function get()
    {
        $response = $this->getCall();

        if (array_key_exists('error', $response)) {
            throw new ShipXException($response['message']);
        }

        return [
            'count' => $response['count'],
            'page' => $response['page'],
            'pages' => (int)ceil($response['count'] === 0 ? 1 : $response['count'] / $response['per_page']),
            'items' => $response['items'],
        ];
    }
}
