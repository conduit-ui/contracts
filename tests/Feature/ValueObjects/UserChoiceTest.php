<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\UserChoice;

describe('UserChoice', function (): void {
    it('can be instantiated with option id only', function (): void {
        $choice = new UserChoice(optionId: 'option-1');

        expect($choice)->toBeInstanceOf(UserChoice::class)
            ->and($choice->optionId)->toBe('option-1')
            ->and($choice->customInput)->toBeNull()
            ->and($choice->metadata)->toBe([]);
    });

    it('can be instantiated with custom input', function (): void {
        $choice = new UserChoice(
            optionId: 'option-custom',
            customInput: 'My custom answer'
        );

        expect($choice->optionId)->toBe('option-custom')
            ->and($choice->customInput)->toBe('My custom answer')
            ->and($choice->metadata)->toBe([]);
    });

    it('can be instantiated with metadata', function (): void {
        $metadata = ['timestamp' => now()->toISOString(), 'source' => 'cli'];

        $choice = new UserChoice(
            optionId: 'option-1',
            metadata: $metadata
        );

        expect($choice->metadata)->toBe($metadata);
    });

    it('detects when custom input is provided', function (): void {
        $choiceWithInput = new UserChoice(
            optionId: 'option-1',
            customInput: 'Some input'
        );

        $choiceWithoutInput = new UserChoice(optionId: 'option-1');

        expect($choiceWithInput->hasCustomInput())->toBeTrue()
            ->and($choiceWithoutInput->hasCustomInput())->toBeFalse();
    });

    it('treats empty string as no custom input', function (): void {
        $choice = new UserChoice(
            optionId: 'option-1',
            customInput: ''
        );

        expect($choice->hasCustomInput())->toBeFalse();
    });

    it('is readonly', function (): void {
        $choice = new UserChoice(optionId: 'option-1');

        expect(fn () => $choice->optionId = 'different-id')
            ->toThrow(Error::class);
    });
});
