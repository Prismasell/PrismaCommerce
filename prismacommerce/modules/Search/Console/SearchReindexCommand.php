<?php

namespace Modules\Search\Console;

use Illuminate\Console\Command;
use Modules\Search\Services\CatalogIndexer;

/**
 * Rebuilds the catalog search index from active products.
 */
class SearchReindexCommand extends Command
{
    protected $signature = 'search:reindex';

    protected $description = 'Rebuild the catalog search index from active products';

    public function handle(CatalogIndexer $indexer): int
    {
        $count = $indexer->reindex();

        $this->info("Indexed {$count} product(s).");

        return self::SUCCESS;
    }
}
