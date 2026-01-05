<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\QueryResult;

describe('QueryResult', function (): void {
    beforeEach(function (): void {
        $this->testResults = [
            ['data' => ['title' => 'Result 1'], 'score' => 0.95, 'embedding' => [0.1, 0.2]],
            ['data' => ['title' => 'Result 2'], 'score' => 0.85, 'embedding' => [0.2, 0.3]],
            ['data' => ['title' => 'Result 3'], 'score' => 0.75, 'embedding' => [0.3, 0.4]],
            ['data' => ['title' => 'Result 4'], 'score' => 0.65, 'embedding' => [0.4, 0.5]],
        ];
    });

    it('can be instantiated with all properties', function (): void {
        $metadata = ['query' => 'test search', 'collection' => 'knowledge'];

        $queryResult = new QueryResult(
            results: $this->testResults,
            total: 4,
            maxScore: 0.95,
            metadata: $metadata
        );

        expect($queryResult)->toBeInstanceOf(QueryResult::class)
            ->and($queryResult->results)->toBe($this->testResults)
            ->and($queryResult->total)->toBe(4)
            ->and($queryResult->maxScore)->toBe(0.95)
            ->and($queryResult->metadata)->toBe($metadata);
    });

    it('filters results above default threshold', function (): void {
        $queryResult = new QueryResult(
            results: $this->testResults,
            total: 4,
            maxScore: 0.95
        );

        $filtered = $queryResult->getAboveThreshold();

        expect($filtered)->toHaveCount(3)
            ->and($filtered[0]['score'])->toBe(0.95)
            ->and($filtered[1]['score'])->toBe(0.85)
            ->and($filtered[2]['score'])->toBe(0.75);
    });

    it('filters results above custom threshold', function (): void {
        $queryResult = new QueryResult(
            results: $this->testResults,
            total: 4,
            maxScore: 0.95
        );

        $filtered = $queryResult->getAboveThreshold(threshold: 0.8);

        expect($filtered)->toHaveCount(2)
            ->and($filtered[0]['score'])->toBe(0.95)
            ->and($filtered[1]['score'])->toBe(0.85);
    });

    it('gets top N results', function (): void {
        $queryResult = new QueryResult(
            results: $this->testResults,
            total: 4,
            maxScore: 0.95
        );

        $top2 = $queryResult->getTop(2);

        expect($top2)->toHaveCount(2)
            ->and($top2[0]['score'])->toBe(0.95)
            ->and($top2[1]['score'])->toBe(0.85);
    });

    it('detects when results exist', function (): void {
        $withResults = new QueryResult(
            results: $this->testResults,
            total: 4,
            maxScore: 0.95
        );

        $withoutResults = new QueryResult(
            results: [],
            total: 0,
            maxScore: 0.0
        );

        expect($withResults->hasResults())->toBeTrue()
            ->and($withoutResults->hasResults())->toBeFalse();
    });

    it('gets first result', function (): void {
        $queryResult = new QueryResult(
            results: $this->testResults,
            total: 4,
            maxScore: 0.95
        );

        $first = $queryResult->first();

        expect($first)->toBe($this->testResults[0])
            ->and($first['score'])->toBe(0.95);
    });

    it('returns null when no results exist', function (): void {
        $queryResult = new QueryResult(
            results: [],
            total: 0,
            maxScore: 0.0
        );

        expect($queryResult->first())->toBeNull();
    });

    it('is readonly', function (): void {
        $queryResult = new QueryResult(
            results: $this->testResults,
            total: 4,
            maxScore: 0.95
        );

        expect(fn () => $queryResult->total = 10)
            ->toThrow(Error::class);
    });
});
