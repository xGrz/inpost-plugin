<?php

namespace Xgrz\InPost\ApiRequests;

class ListShipment extends BaseShipXCall
{
    protected string $endpoint = '/v1/organizations/:id/shipments';

    public function get()
    {
        $response = $this->getCall();

        return isset($response['error'])
            ? $response
            : $response['items'];
    }
}
