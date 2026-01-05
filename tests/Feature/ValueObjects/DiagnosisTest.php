<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\Diagnosis;

describe('Diagnosis', function (): void {
    it('can be instantiated with all properties', function (): void {
        $requiredTools = ['php-fixer', 'pest'];
        $metadata = ['file' => 'TestClass.php', 'line' => 42];

        $diagnosis = new Diagnosis(
            type: 'test_failure',
            severity: 'high',
            fixable: true,
            requiredTools: $requiredTools,
            complexity: 0.6,
            metadata: $metadata
        );

        expect($diagnosis)->toBeInstanceOf(Diagnosis::class)
            ->and($diagnosis->type)->toBe('test_failure')
            ->and($diagnosis->severity)->toBe('high')
            ->and($diagnosis->fixable)->toBeTrue()
            ->and($diagnosis->requiredTools)->toBe($requiredTools)
            ->and($diagnosis->complexity)->toBe(0.6)
            ->and($diagnosis->metadata)->toBe($metadata);
    });

    it('identifies critical issues', function (): void {
        $critical = new Diagnosis(
            type: 'security_vulnerability',
            severity: 'critical',
            fixable: false,
            requiredTools: [],
            complexity: 1.0
        );

        $nonCritical = new Diagnosis(
            type: 'lint_error',
            severity: 'low',
            fixable: true,
            requiredTools: [],
            complexity: 0.2
        );

        expect($critical->isCritical())->toBeTrue()
            ->and($nonCritical->isCritical())->toBeFalse();
    });

    it('determines when to attempt automated fix', function (): void {
        $shouldFix = new Diagnosis(
            type: 'lint_error',
            severity: 'low',
            fixable: true,
            requiredTools: [],
            complexity: 0.5
        );

        $tooComplex = new Diagnosis(
            type: 'architecture_issue',
            severity: 'high',
            fixable: true,
            requiredTools: [],
            complexity: 0.9
        );

        $notFixable = new Diagnosis(
            type: 'breaking_change',
            severity: 'critical',
            fixable: false,
            requiredTools: [],
            complexity: 0.3
        );

        expect($shouldFix->shouldAttemptFix())->toBeTrue()
            ->and($tooComplex->shouldAttemptFix())->toBeFalse()
            ->and($notFixable->shouldAttemptFix())->toBeFalse();
    });

    it('provides human-readable description for fixable issues', function (): void {
        $diagnosis = new Diagnosis(
            type: 'test_failure',
            severity: 'medium',
            fixable: true,
            requiredTools: [],
            complexity: 0.4
        );

        expect($diagnosis->describe())->toBe('medium test_failure (fixable)');
    });

    it('provides human-readable description for non-fixable issues', function (): void {
        $diagnosis = new Diagnosis(
            type: 'breaking_change',
            severity: 'critical',
            fixable: false,
            requiredTools: [],
            complexity: 0.9
        );

        expect($diagnosis->describe())->toBe('critical breaking_change (requires manual intervention)');
    });

    it('is readonly', function (): void {
        $diagnosis = new Diagnosis(
            type: 'test_failure',
            severity: 'low',
            fixable: true,
            requiredTools: [],
            complexity: 0.3
        );

        expect(fn () => $diagnosis->severity = 'critical')
            ->toThrow(Error::class);
    });
});
