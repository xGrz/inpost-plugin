<?php

namespace Xgrz\InPost\ApiRequests;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Xgrz\InPost\Exceptions\ShipXShipmentNotFoundException;

class Tracking extends BaseShipXCall
{
    protected string $endpoint = '/v1/tracking/:tracking_number';

    /**
     * @throws ShipXShipmentNotFoundException
     * @throws ConnectionException
     */
    public function get(string $tracking_number)
    {
        $this->setProp('tracking_number', $tracking_number);
        $response = $this->getCall();

        if (isset($response['error'])) {
            ShipXShipmentNotFoundException::fromResponse($response);
        }

        $response['tracking'] = collect($response['tracking_details'] ?? [])
            ->map(fn($event) => [
                'datetime' => Carbon::parse($event['datetime']),
                'status' => $event['status'],
                'status_pl' => __('inpost::status.' . $event['status']),
                'code' => $event['origin_status'],
            ])
            ->toArray();

        return $response;
    }
}
