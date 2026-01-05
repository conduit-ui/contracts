<?php

declare(strict_types=1);

namespace ConduitUI\Contracts\Roles;

use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\Result;

/**
 * Memory Provider - Store and retrieve knowledge.
 *
 * Role: ToolRole::MEMORY
 * Purpose: Persist and recall knowledge for context and learning
 * Examples: Vector databases, knowledge bases, embeddings, caching
 *
 * Pattern from: User's Memory role definition
 */
interface MemoryProvider extends Tool
{
    /**
     * Store knowledge in memory system.
     *
     * Example:
     * ```php
     * $result = $vectorDb->store([
     *     'type' => 'solution_pattern',
     *     'content' => 'For authentication bugs, check session config',
     *     'metadata' => [
     *         'tags' => ['auth', 'session', 'bug'],
     *         'source' => 'issue-123',
     *         'confidence' => 0.95
     *     ]
     * ]);
     * // Returns: Result::success([
     * //     'memory_id' => 'mem-456',
     * //     'stored_at' => '2025-01-04T12:00:00Z',
     * //     'embedding_dimension' => 1536
     * // ])
     * ```
     *
     * @param  array<string, mixed>  $data  Knowledge to store with metadata
     * @return Result Storage result with memory ID
     */
    public function store(array $data): Result;

    /**
     * Retrieve relevant knowledge by query.
     *
     * Searches memory for relevant context using:
     * - Semantic similarity (embeddings)
     * - Keyword matching
     * - Tag filtering
     * - Recency weighting
     *
     * Example:
     * ```php
     * $result = $vectorDb->retrieve('login validation error', [
     *     'limit' => 5,
     *     'min_similarity' => 0.7,
     *     'filters' => ['tags' => ['auth']],
     * ]);
     * // Returns: Result::success([
     * //     'results' => [
     * //         [
     * //             'memory_id' => 'mem-456',
     * //             'content' => 'For authentication bugs...',
     * //             'similarity' => 0.92,
     * //             'metadata' => [...]
     * //         ]
     * //     ],
     * //     'total_results' => 1
     * // ])
     * ```
     *
     * @param  string  $query  Search query (natural language)
     * @param  array<string, mixed>  $options  Search configuration
     * @return Result Retrieved knowledge with similarity scores
     */
    public function retrieve(string $query, array $options = []): Result;

    /**
     * Generate embedding vector for content.
     *
     * Converts text to high-dimensional vector for:
     * - Semantic search
     * - Similarity comparison
     * - Clustering
     * - Classification
     *
     * Example:
     * ```php
     * $result = $vectorDb->embed('Authentication session bug');
     * // Returns: Result::success([
     * //     'embedding' => [0.123, -0.456, ...], // 1536 dimensions
     * //     'model' => 'text-embedding-3-small',
     * //     'tokens_used' => 5
     * // ])
     * ```
     *
     * @param  string  $content  Content to embed
     * @return Result Embedding vector with metadata
     */
    public function embed(string $content): Result;
}
