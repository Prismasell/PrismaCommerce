<?php

namespace Modules\Settings\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $store_id
 * @property string $group
 * @property string $key
 * @property string|null $value
 */
class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'store_id',
        'group',
        'key',
        'value',
    ];

    protected $attributes = [
        'store_id' => 0,
    ];
}
