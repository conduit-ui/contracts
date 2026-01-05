<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Query Result - Result of querying the knowledge base.
 *
 * Used by KnowledgeAware tools to retrieve learned patterns.
 */
readonly class QueryResult
{
    /**
     * @param  array<int, array{data: array, score: float, embedding: array}>  $results  Query results with similarity scores
     * @param  int  $total  Total number of results found
     * @param  float  $maxScore  Highest similarity score
     * @param  array<string, mixed>  $metadata  Query metadata
     */
    public function __construct(
        public array $results,
        public int $total,
        public float $maxScore,
        public array $metadata = [],
    ) {}

    /**
     * Get results above similarity threshold.
     */
    public function getAboveThreshold(float $threshold = 0.7): array
    {
        return array_filter(
            $this->results,
            fn (array $result) => $result['score'] >= $threshold
        );
    }

    /**
     * Get top N results.
     */
    public function getTop(int $n): array
    {
        return array_slice($this->results, 0, $n);
    }

    /**
     * Check if any results were found.
     */
    public function hasResults(): bool
    {
        return $this->total > 0;
    }

    /**
     * Get first result (highest score).
     */
    public function first(): ?array
    {
        return $this->results[0] ?? null;
    }
}
