<?php

namespace Modules\Search\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\SearchIndexContract;
use Modules\Commerce\Support\SearchDocument;
use Modules\Search\Services\DatabaseSearchIndex;
use Tests\TestCase;

class DatabaseSearchIndexTest extends TestCase
{
    use RefreshDatabase;

    private DatabaseSearchIndex $index;

    protected function setUp(): void
    {
        parent::setUp();

        $this->index = app(DatabaseSearchIndex::class);
    }

    public function test_it_is_bound_as_the_kernel_search_contract(): void
    {
        $this->assertInstanceOf(DatabaseSearchIndex::class, app(SearchIndexContract::class));
    }

    public function test_index_and_search_by_text(): void
    {
        $this->index->index(new SearchDocument('products', 'prod_1', 'Red Running Shoes', 'Red Running Shoes lightweight', payload: ['id' => 'prod_1']));
        $this->index->index(new SearchDocument('products', 'prod_2', 'Blue Hat', 'Blue Hat wool', payload: ['id' => 'prod_2']));

        $hits = $this->index->search('products', 'running');

        $this->assertCount(1, $hits);
        $this->assertSame('prod_1', $hits[0]['id']);
    }

    public function test_reindexing_the_same_document_replaces_it(): void
    {
        $this->index->index(new SearchDocument('products', 'prod_1', 'Old Name', 'Old Name', payload: ['id' => 'prod_1']));
        $this->index->index(new SearchDocument('products', 'prod_1', 'New Name', 'New Name', payload: ['id' => 'prod_1', 'v' => 2]));

        $hits = $this->index->search('products', 'new');
        $this->assertCount(1, $hits);
        $this->assertSame(2, $hits[0]['v']);
        $this->assertSame([], $this->index->search('products', 'old'));
    }

    public function test_filters_narrow_results(): void
    {
        $this->index->index(new SearchDocument('products', 'prod_1', 'Shoe A', 'Shoe A', ['type' => 'simple'], ['id' => 'prod_1']));
        $this->index->index(new SearchDocument('products', 'prod_2', 'Shoe B', 'Shoe B', ['type' => 'variable'], ['id' => 'prod_2']));

        $hits = $this->index->search('products', 'shoe', ['type' => 'variable']);

        $this->assertCount(1, $hits);
        $this->assertSame('prod_2', $hits[0]['id']);
    }

    public function test_remove_and_flush(): void
    {
        $this->index->index(new SearchDocument('products', 'prod_1', 'A', 'A', payload: ['id' => 'prod_1']));
        $this->index->index(new SearchDocument('products', 'prod_2', 'B', 'B', payload: ['id' => 'prod_2']));

        $this->index->remove('products', 'prod_1');
        $this->assertCount(1, $this->index->search('products', ''));

        $this->index->flush('products');
        $this->assertSame([], $this->index->search('products', ''));
    }
}
