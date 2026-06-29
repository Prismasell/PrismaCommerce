<?php

namespace Modules\Commerce\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Modules\Commerce\Concerns\HasPublicId;

class PublicIdModel extends Model
{
    use HasPublicId;

    protected $table = 'commerce_public_id_test';

    protected $guarded = [];

    public $timestamps = false;

    public function publicIdPrefix(): string
    {
        return 'tst';
    }
}
