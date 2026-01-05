<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Contracts\Roles;

use ConduitUI\Contracts\Roles\MemoryProvider;
use ConduitUI\Tests\Contracts\ToolContractTest;

/**
 * Abstract test case for MemoryProvider implementations.
 *
 * Extend this class to automatically validate your MemoryProvider implementation.
 */
abstract class MemoryProviderContractTest extends ToolContractTest
{
    /**
     * Get valid content to store for testing.
     */
    abstract protected function getValidContent(): string;

    /**
     * Get valid metadata for testing.
     *
     * @return array<string, mixed>
     */
    abstract protected function getValidMetadata(): array;

    /** @test */
    public function it_implements_memory_provider_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(MemoryProvider::class);
    }

    /** @test */
    public function it_stores_content_successfully(): void
    {
        $content = $this->getValidContent();
        $metadata = $this->getValidMetadata();

        $result = $this->tool->store($content, $metadata);

        expect($result)->toBeASuccessfulResult()
            ->and($result->data)->toHaveKey('entry_id');
    }

    /** @test */
    public function it_retrieves_stored_content(): void
    {
        $content = $this->getValidContent();
        $metadata = $this->getValidMetadata();

        $storeResult = $this->tool->store($content, $metadata);
        $entryId = $storeResult->data['entry_id'];

        $retrieveResult = $this->tool->retrieve($entryId);

        expect($retrieveResult)->toBeASuccessfulResult()
            ->and($retrieveResult->data['content'])->toBe($content);
    }

    /** @test */
    public function it_embeds_content_as_vector(): void
    {
        $content = $this->getValidContent();

        $embedding = $this->tool->embed($content);

        expect($embedding)
            ->toBeArray()
            ->not->toBeEmpty()
            ->each->toBeFloat();
    }

    /** @test */
    public function it_searches_by_semantic_similarity(): void
    {
        $query = 'test query';

        $results = $this->tool->search($query, limit: 10);

        expect($results)
            ->toBeArray()
            ->and($results)->toHaveKey('entries')
            ->and($results['entries'])->toBeArray();
    }

    /** @test */
    public function it_filters_search_by_metadata(): void
    {
        $query = 'test query';
        $filters = ['category' => 'test'];

        $results = $this->tool->search($query, filters: $filters);

        expect($results)->toHaveKey('entries');
    }

    /** @test */
    public function it_deletes_stored_content(): void
    {
        $content = $this->getValidContent();
        $metadata = $this->getValidMetadata();

        $storeResult = $this->tool->store($content, $metadata);
        $entryId = $storeResult->data['entry_id'];

        $deleteResult = $this->tool->delete($entryId);

        expect($deleteResult)->toBeASuccessfulResult();

        $retrieveResult = $this->tool->retrieve($entryId);
        expect($retrieveResult)->toBeAFailedResult();
    }

    /** @test */
    public function it_updates_stored_content(): void
    {
        $content = $this->getValidContent();
        $metadata = $this->getValidMetadata();

        $storeResult = $this->tool->store($content, $metadata);
        $entryId = $storeResult->data['entry_id'];

        $newContent = 'Updated content';
        $updateResult = $this->tool->update($entryId, $newContent);

        expect($updateResult)->toBeASuccessfulResult();

        $retrieveResult = $this->tool->retrieve($entryId);
        expect($retrieveResult->data['content'])->toBe($newContent);
    }

    /** @test */
    public function it_handles_non_existent_entry_gracefully(): void
    {
        $fakeId = 'non-existent-id';

        $result = $this->tool->retrieve($fakeId);

        expect($result)->toBeAFailedResult();
    }
}
