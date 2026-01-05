<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\ValidationResult;

describe('ValidationResult', function (): void {
    it('can be instantiated directly', function (): void {
        $errors = ['Field is required'];
        $warnings = ['Field is deprecated'];
        $metadata = ['validator' => 'custom'];

        $result = new ValidationResult(
            valid: false,
            errors: $errors,
            warnings: $warnings,
            metadata: $metadata
        );

        expect($result)->toBeInstanceOf(ValidationResult::class)
            ->and($result->valid)->toBeFalse()
            ->and($result->errors)->toBe($errors)
            ->and($result->warnings)->toBe($warnings)
            ->and($result->metadata)->toBe($metadata);
    });

    it('can be created via valid named constructor', function (): void {
        $warnings = ['Consider updating this field'];
        $metadata = ['checked_fields' => 5];

        $result = ValidationResult::valid($warnings, $metadata);

        expect($result->valid)->toBeTrue()
            ->and($result->errors)->toBe([])
            ->and($result->warnings)->toBe($warnings)
            ->and($result->metadata)->toBe($metadata);
    });

    it('can be created via invalid named constructor', function (): void {
        $errors = ['Email format invalid', 'Password too short'];
        $warnings = ['Username contains special characters'];
        $metadata = ['severity' => 'high'];

        $result = ValidationResult::invalid($errors, $warnings, $metadata);

        expect($result->valid)->toBeFalse()
            ->and($result->errors)->toBe($errors)
            ->and($result->warnings)->toBe($warnings)
            ->and($result->metadata)->toBe($metadata);
    });

    it('detects presence of errors', function (): void {
        $resultWithErrors = ValidationResult::invalid(['Error 1', 'Error 2']);
        $resultWithoutErrors = ValidationResult::valid();

        expect($resultWithErrors->hasErrors())->toBeTrue()
            ->and($resultWithoutErrors->hasErrors())->toBeFalse();
    });

    it('detects presence of warnings', function (): void {
        $resultWithWarnings = ValidationResult::valid(['Warning 1']);
        $resultWithoutWarnings = ValidationResult::valid();

        expect($resultWithWarnings->hasWarnings())->toBeTrue()
            ->and($resultWithoutWarnings->hasWarnings())->toBeFalse();
    });

    it('counts total issues', function (): void {
        $result = ValidationResult::invalid(
            errors: ['Error 1', 'Error 2'],
            warnings: ['Warning 1', 'Warning 2', 'Warning 3']
        );

        expect($result->issueCount())->toBe(5);
    });

    it('is readonly', function (): void {
        $result = ValidationResult::valid();

        expect(fn () => $result->valid = false)
            ->toThrow(Error::class);
    });
});
