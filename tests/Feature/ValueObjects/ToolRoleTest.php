<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\ToolRole;

describe('ToolRole', function (): void {
    it('has all 8 expected roles', function (): void {
        $roles = ToolRole::cases();

        expect($roles)->toHaveCount(8)
            ->and($roles)->toContain(ToolRole::MUSIC)
            ->and($roles)->toContain(ToolRole::INTAKE)
            ->and($roles)->toContain(ToolRole::ATTEMPT)
            ->and($roles)->toContain(ToolRole::SUBMISSION)
            ->and($roles)->toContain(ToolRole::VALIDATION)
            ->and($roles)->toContain(ToolRole::DELIVERY)
            ->and($roles)->toContain(ToolRole::MEMORY)
            ->and($roles)->toContain(ToolRole::ANALYSIS);
    });

    it('has correct string values', function (): void {
        expect(ToolRole::MUSIC->value)->toBe('music')
            ->and(ToolRole::INTAKE->value)->toBe('intake')
            ->and(ToolRole::ATTEMPT->value)->toBe('attempt')
            ->and(ToolRole::SUBMISSION->value)->toBe('submission')
            ->and(ToolRole::VALIDATION->value)->toBe('validation')
            ->and(ToolRole::DELIVERY->value)->toBe('delivery')
            ->and(ToolRole::MEMORY->value)->toBe('memory')
            ->and(ToolRole::ANALYSIS->value)->toBe('analysis');
    });

    it('provides human-readable descriptions for all roles', function (): void {
        expect(ToolRole::MUSIC->description())->toBe('Provide context and ambiance through music/audio')
            ->and(ToolRole::INTAKE->description())->toBe('Receive and classify work requests')
            ->and(ToolRole::ATTEMPT->description())->toBe('Try solution implementations')
            ->and(ToolRole::SUBMISSION->description())->toBe('Propose solutions for review')
            ->and(ToolRole::VALIDATION->description())->toBe('Validate quality and correctness')
            ->and(ToolRole::DELIVERY->description())->toBe('Deploy and ship solutions')
            ->and(ToolRole::MEMORY->description())->toBe('Store and retrieve knowledge')
            ->and(ToolRole::ANALYSIS->description())->toBe('Analyze and reason about problems');
    });

    it('can be instantiated from string value', function (): void {
        $role = ToolRole::from('music');

        expect($role)->toBe(ToolRole::MUSIC);
    });

    it('throws exception for invalid string value', function (): void {
        expect(fn () => ToolRole::from('invalid'))
            ->toThrow(ValueError::class);
    });

    it('can be checked for equality', function (): void {
        $role1 = ToolRole::MUSIC;
        $role2 = ToolRole::MUSIC;
        $role3 = ToolRole::INTAKE;

        expect($role1)->toBe($role2)
            ->and($role1)->not->toBe($role3);
    });
});
