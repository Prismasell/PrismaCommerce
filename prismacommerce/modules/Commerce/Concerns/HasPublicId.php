<?php

namespace Modules\Commerce\Concerns;

use Modules\Commerce\Support\PublicId;

/**
 * Gives an Eloquent model a stable, prefixed public identifier separate from
 * its internal primary key. The public id is generated on create and used as
 * the route key, so URLs and APIs never expose internal database IDs.
 *
 * Consuming models implement publicIdPrefix() and add a unique `public_id`
 * column via the $table->publicId() migration macro.
 */
trait HasPublicId
{
    public static function bootHasPublicId(): void
    {
        static::creating(function ($model): void {
            $column = $model->getPublicIdColumn();

            if (empty($model->{$column})) {
                $model->{$column} = (string) PublicId::generate($model->publicIdPrefix());
            }
        });
    }

    abstract public function publicIdPrefix(): string;

    public function getPublicIdColumn(): string
    {
        return 'public_id';
    }

    public function getRouteKeyName(): string
    {
        return $this->getPublicIdColumn();
    }
}
