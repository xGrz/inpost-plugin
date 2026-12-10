<?php

namespace Xgrz\InPost\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $inpost_ident
 * @property ?string $tracking_number
 * @property ?string $return_tracking_number
 * @property ?string $status
 */
class InPostShipmentNumber extends Model
{
    protected $primaryKey = 'inpost_ident';
    protected $keyType = 'string';
    protected $table = 'inpost_shipment_numbers';
    protected $guarded = [];
}
