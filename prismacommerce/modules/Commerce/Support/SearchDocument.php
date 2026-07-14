<?php

namespace Modules\Commerce\Support;

/**
 * A normalized, storefront-safe document to be indexed for search. `title`/`body`
 * are the searchable text; `filters` are exact-match facets; `payload` is the
 * projection returned to clients as a search hit (never internal model data).
 */
final readonly class SearchDocument
{
    /**
     * @param  array<string, mixed>  $filters
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        public string $index,
        public string $id,
        public string $title,
        public string $body,
        public array $filters = [],
        public array $payload = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'index' => $this->index,
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
            'filters' => $this->filters,
            'payload' => $this->payload,
        ];
    }
}
