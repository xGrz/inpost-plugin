<?php

namespace Xgrz\InPost\DTOs;

use Illuminate\Http\Client\ConnectionException;
use Xgrz\InPost\ApiRequests\CreateDispatchOrder;
use Xgrz\InPost\Casts\PostCodeCast;
use Xgrz\InPost\Exceptions\ShipXConfigurationException;
use Xgrz\InPost\Exceptions\ShipXException;

class DispatchOrder
{
    protected array $shipments = [];
    protected array $address = [
        'street' => '',
        'building_number' => '',
        'city' => '',
        'post_code' => '',
        'country_code' => 'PL',
    ];
    protected string $phone = '';
    protected string $name = '';
    protected ?string $office_hours = NULL;
    protected ?string $email = NULL;
    protected ?string $comment = NULL;

    public function setInpostShipmentId(null|string|array $inpostShipmentId = NULL): DispatchOrder
    {
        if (filled($inpostShipmentId)) {
            if (is_array($inpostShipmentId)) {
                foreach ($inpostShipmentId as $shipment) {
                    $this->shipments[] = $shipment;
                }
            } else {
                $this->shipments[] = $inpostShipmentId;
            }
        }

        return $this;
    }

    public function name(string $name): DispatchOrder
    {
        $this->name = $name;
        return $this;
    }

    public function email(string $email): DispatchOrder
    {
        $this->email = $email;
        return $this;
    }

    public function phone(string $phone): DispatchOrder
    {
        $this->phone = preg_replace('/\D/', '', $phone);
        return $this;
    }

    public function officeHours(string $officeHours): DispatchOrder
    {
        $this->office_hours = $officeHours;
        return $this;
    }

    public function comment(string $comment): DispatchOrder
    {
        $this->comment = $comment;
        return $this;
    }

    public function address(string $street, string $number, string $city, string $postCode): DispatchOrder
    {
        $this->address['street'] = $street;
        $this->address['building_number'] = $number;
        $this->address['city'] = $city;
        $this->address['post_code'] = PostCodeCast::formatToPostCode($postCode);
        return $this;
    }

    public function toPayload(): array
    {
        return collect([
            'shipments' => $this->shipments,
            'office_hours' => $this->office_hours,
            'address' => $this->address,
            'email' => $this->email,
            'phone' => $this->phone,
            'name' => $this->name,
            'comment' => $this->comment,
        ])
            ->dot()
            ->filter(fn($row) => filled($row))
            ->undot()
            ->toArray();
    }

    /**
     * @throws ShipXException
     * @throws ConnectionException
     * @throws ShipXConfigurationException
     */
    public function send()
    {
        return (new CreateDispatchOrder())->post($this);
    }
}