<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\Option;

describe('Option', function (): void {
    it('can be instantiated with required properties', function (): void {
        $option = new Option(
            id: 'option-1',
            label: 'First Option',
            description: 'Description of first option'
        );

        expect($option)->toBeInstanceOf(Option::class)
            ->and($option->id)->toBe('option-1')
            ->and($option->label)->toBe('First Option')
            ->and($option->description)->toBe('Description of first option')
            ->and($option->metadata)->toBe([]);
    });

    it('can be instantiated with metadata', function (): void {
        $metadata = ['color' => 'blue', 'icon' => 'star'];

        $option = new Option(
            id: 'option-1',
            label: 'First Option',
            description: 'Description',
            metadata: $metadata
        );

        expect($option->metadata)->toBe($metadata);
    });

    it('is readonly', function (): void {
        $option = new Option(
            id: 'option-1',
            label: 'First Option',
            description: 'Description'
        );

        expect(fn () => $option->id = 'different-id')
            ->toThrow(Error::class);
    });
});
