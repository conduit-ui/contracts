<?php

declare(strict_types=1);

namespace ConduitUI\Contracts;

use ConduitUI\ValueObjects\Context;
use ConduitUI\ValueObjects\QueryResult;
use ConduitUI\ValueObjects\Result;

/**
 * KnowledgeAware - Required for ALL tools to enable knowledge integration.
 *
 * Every tool records its results to the knowledge base and can query for patterns.
 * This enables the ecosystem to learn and improve over time.
 *
 * Pattern from: RAG (Retrieval Augmented Generation), semantic search
 * Industry patterns: LlamaIndex, Haystack, vector databases
 *
 * Knowledge Flow:
 * 1. Tool executes operation
 * 2. Records result to knowledge base (with embeddings)
 * 3. Future operations query knowledge for patterns
 * 4. Tool gets smarter over time
 *
 * Example:
 * ```php
 * class SpotifyTool implements Tool, KnowledgeAware
 * {
 *     use RecordsKnowledge;  // Default implementation
 *
 *     public function execute(Context $context): Result
 *     {
 *         // Load learned patterns
 *         $patterns = $this->queryKnowledge(['state' => $context->state]);
 *
 *         // Do work
 *         $result = $this->doWork($context, $patterns);
 *
 *         // Record for future learning
 *         $this->recordToKnowledge($result);
 *
 *         return $result;
 *     }
 * }
 * ```
 */
interface KnowledgeAware
{
    /**
     * Record action result to knowledge base.
     *
     * Should store:
     * - Result data (sanitized)
     * - Context that led to result
     * - Timestamp
     * - Embeddings (for semantic search)
     * - Provider metadata
     *
     * Pattern from: Prefrontal Cortex knowledge integration
     *
     * @param  Result  $result  The result to record
     */
    public function recordToKnowledge(Result $result): void;

    /**
     * Load context from knowledge collection.
     *
     * Used to load recent history or learned patterns for a specific collection.
     * Each project can have its own collection while accessing global knowledge.
     *
     * Example:
     * ```php
     * // Load recent music history
     * $context = $this->loadContext('music-history');
     *
     * // Use to inform next operation
     * $playlist = $this->selectBasedOn($context);
     * ```
     *
     * @param  string  $collection  Collection identifier (project-specific or global)
     * @return Context Loaded context from knowledge
     */
    public function loadContext(string $collection): Context;

    /**
     * Query knowledge base with criteria.
     *
     * Semantic search across knowledge base to find relevant patterns.
     *
     * Example:
     * ```php
     * // Find similar past failures
     * $similar = $this->queryKnowledge([
     *     'type' => 'test_failure',
     *     'error' => 'TypeError',
     *     'limit' => 5,
     * ]);
     *
     * // Learn from past fixes
     * $fix = $this->applyLearnedPattern($similar);
     * ```
     *
     * @param  array<string, mixed>  $criteria  Search criteria
     * @return QueryResult Query results with embeddings and similarity scores
     */
    public function queryKnowledge(array $criteria): QueryResult;
}
