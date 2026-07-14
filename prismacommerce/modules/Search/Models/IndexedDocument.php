<?php

namespace Modules\Search\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A stored search document (the database search driver's backing record). Not a
 * domain entity — it holds a projected, storefront-safe payload keyed by index +
 * source document id.
 *
 * @property array<string, mixed> $filters
 * @property array<string, mixed> $payload
 */
class IndexedDocument extends Model
{
    protected $table = 'search_documents';

    protected $fillable = [
        'index',
        'doc_id',
        'title',
        'body',
        'filters',
        'payload',
    ];

    protected $casts = [
        'filters' => 'array',
        'payload' => 'array',
    ];
}
