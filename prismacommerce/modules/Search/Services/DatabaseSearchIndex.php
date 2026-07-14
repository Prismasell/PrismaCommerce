<?php

namespace Modules\Search\Services;

use Modules\Commerce\Contracts\SearchIndexContract;
use Modules\Commerce\Support\SearchDocument;
use Modules\Search\Models\IndexedDocument;

/**
 * Dependency-free, database-backed search driver: LIKE matching over title/body
 * with exact-match filters applied in PHP (portable across SQLite/MySQL). The
 * default SearchIndexContract binding; a real engine plugin can re-bind the
 * contract without changing callers.
 */
class DatabaseSearchIndex implements SearchIndexContract
{
    public function index(SearchDocument $document): void
    {
        IndexedDocument::query()->updateOrCreate(
            ['index' => $document->index, 'doc_id' => $document->id],
            [
                'title' => $document->title,
                'body' => $document->body,
                'filters' => $document->filters,
                'payload' => $document->payload,
            ],
        );
    }

    public function remove(string $index, string $id): void
    {
        IndexedDocument::query()->where('index', $index)->where('doc_id', $id)->delete();
    }

    public function flush(string $index): void
    {
        IndexedDocument::query()->where('index', $index)->delete();
    }

    public function search(string $index, string $query, array $filters = []): array
    {
        $builder = IndexedDocument::query()->where('index', $index);

        $term = trim($query);

        if ($term !== '') {
            $builder->where(function ($q) use ($term): void {
                $q->where('title', 'like', '%'.$term.'%')
                    ->orWhere('body', 'like', '%'.$term.'%');
            });
        }

        return $builder->orderBy('title')->get()
            ->filter(fn (IndexedDocument $doc): bool => $this->matchesFilters($doc, $filters))
            ->map(fn (IndexedDocument $doc): array => $doc->payload)
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function matchesFilters(IndexedDocument $doc, array $filters): bool
    {
        foreach ($filters as $key => $value) {
            if (($doc->filters[$key] ?? null) !== $value) {
                return false;
            }
        }

        return true;
    }
}
