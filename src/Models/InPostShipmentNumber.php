<?php

namespace Xgrz\InPost\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string  $inpost_ident
 * @property ?string $tracking_number
 * @property ?string $return_tracking_number
 * @property ?string $status
 */
class InPostShipmentNumber extends Model
{
    protected $primaryKey = 'inpost_ident';
    public $incrementing = false;
    protected $table = 'inpost_shipment_numbers';
    protected $guarded = [];

    public function tracking(): HasMany
    {
        return $this->hasMany(
            InpostTrackingEvent::class,
            'tracking_number',
            'tracking_number'
        );
    }
}
