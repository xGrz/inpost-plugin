<?php

namespace Xgrz\InPost\DTOs;

use Illuminate\Contracts\Support\Arrayable;
use Xgrz\InPost\Enums\PointStatus;

/** @phpstan-consistent-constructor */
class Point
{
    readonly public ?string $name;
    readonly public ?PointStatus $status;
    readonly public ?float $latitude;
    readonly public ?float $longitude;
    readonly public ?string $location_type;
    readonly public ?string $location_description;
    readonly public ?string $street;
    readonly public ?string $city;
    readonly public ?string $post_code;
    readonly public ?bool $payment_available;
    readonly public ?string $payment_point_description;
    readonly public ?array $payment_type;
    readonly public ?array $functions;
    readonly public ?bool $location_247;
    readonly public ?int $partner_id;
    readonly public ?string $physical_type_mapped;
    readonly public ?string $physical_type_description;
    public ?int $distance = NULL;

    public function __construct(array $data)
    {
        $this->name = $data['name'] ?? NULL;
        $this->status = isset($data['status']) ? PointStatus::from($data['status']) : NULL;
        $this->latitude = $data['latitude'] ?? NULL;
        $this->longitude = $data['longitude'] ?? NULL;
        $this->location_type = $data['location_type'] ?? NULL;
        $this->location_description = $data['location_description'] ?? NULL;
        $this->street = $data['street'] ?? NULL;
        $this->city = $data['city'] ?? NULL;
        $this->post_code = $data['post_code'] ?? NULL;
        $this->payment_available = $data['payment_available'] ?? NULL;
        $this->payment_point_description = $data['payment_point_description'] ?? NULL;
        $this->payment_type = $data['payment_type'] ?? NULL;
        $this->functions = $data['functions'] ?? NULL;
        $this->location_247 = $data['location_247'] ?? NULL;
        $this->partner_id = $data['partner_id'] ?? NULL;
        $this->physical_type_mapped = $data['physical_type_mapped'] ?? NULL;
        $this->physical_type_description = $data['physical_type_description'] ?? NULL;
        $this->distance = $data['distance'] ?? NULL;
    }

    public function distance(?int $distance = NULL): static
    {
        $this->distance = $distance;
        return $this;
    }

    public function isMachine(): bool
    {
        return (bool) $this->physical_type_mapped;
    }

}
