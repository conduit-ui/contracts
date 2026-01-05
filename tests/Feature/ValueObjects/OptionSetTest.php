<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\Option;
use ConduitUI\ValueObjects\OptionSet;

describe('OptionSet', function (): void {
    beforeEach(function (): void {
        $this->testOptions = [
            new Option(id: 'option-1', label: 'Option 1', description: 'First option'),
            new Option(id: 'option-2', label: 'Option 2', description: 'Second option'),
            new Option(id: 'option-3', label: 'Option 3', description: 'Third option'),
        ];
    });

    it('can be instantiated with prompt and options', function (): void {
        $optionSet = new OptionSet(
            prompt: 'Choose an option',
            options: $this->testOptions
        );

        expect($optionSet)->toBeInstanceOf(OptionSet::class)
            ->and($optionSet->prompt)->toBe('Choose an option')
            ->and($optionSet->options)->toBe($this->testOptions)
            ->and($optionSet->allowCustomInput)->toBeTrue();
    });

    it('allows disabling custom input', function (): void {
        $optionSet = new OptionSet(
            prompt: 'Choose an option',
            options: $this->testOptions,
            allowCustomInput: false
        );

        expect($optionSet->allowCustomInput)->toBeFalse();
    });

    it('can find option by id', function (): void {
        $optionSet = new OptionSet(
            prompt: 'Choose an option',
            options: $this->testOptions
        );

        $option = $optionSet->getOption('option-2');

        expect($option)->toBeInstanceOf(Option::class)
            ->and($option->id)->toBe('option-2')
            ->and($option->label)->toBe('Option 2');
    });

    it('returns null for non-existent option id', function (): void {
        $optionSet = new OptionSet(
            prompt: 'Choose an option',
            options: $this->testOptions
        );

        $option = $optionSet->getOption('non-existent');

        expect($option)->toBeNull();
    });

    it('can count options', function (): void {
        $optionSet = new OptionSet(
            prompt: 'Choose an option',
            options: $this->testOptions
        );

        expect($optionSet->count())->toBe(3);
    });

    it('is readonly', function (): void {
        $optionSet = new OptionSet(
            prompt: 'Choose an option',
            options: $this->testOptions
        );

        expect(fn () => $optionSet->prompt = 'Different prompt')
            ->toThrow(Error::class);
    });
});
