<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\EscalationResult;

describe('EscalationResult', function (): void {
    it('can be instantiated directly', function (): void {
        $result = new EscalationResult(
            success: true,
            issueUrl: 'https://github.com/org/repo/issues/123',
            notified: ['@user1', '@team-qa'],
            context: ['priority' => 'high'],
            error: null
        );

        expect($result)->toBeInstanceOf(EscalationResult::class)
            ->and($result->success)->toBeTrue()
            ->and($result->issueUrl)->toBe('https://github.com/org/repo/issues/123')
            ->and($result->notified)->toBe(['@user1', '@team-qa'])
            ->and($result->context)->toBe(['priority' => 'high'])
            ->and($result->error)->toBeNull();
    });

    it('can be created via success named constructor', function (): void {
        $result = EscalationResult::success(
            issueUrl: 'https://github.com/org/repo/issues/456',
            notified: ['@user1'],
            context: ['severity' => 'critical']
        );

        expect($result->success)->toBeTrue()
            ->and($result->issueUrl)->toBe('https://github.com/org/repo/issues/456')
            ->and($result->notified)->toBe(['@user1'])
            ->and($result->context)->toBe(['severity' => 'critical'])
            ->and($result->error)->toBeNull();
    });

    it('can be created via failure named constructor', function (): void {
        $result = EscalationResult::failure('GitHub API unavailable');

        expect($result->success)->toBeFalse()
            ->and($result->issueUrl)->toBeNull()
            ->and($result->notified)->toBe([])
            ->and($result->context)->toBe([])
            ->and($result->error)->toBe('GitHub API unavailable');
    });

    it('detects when notifications were sent', function (): void {
        $resultWithNotifications = EscalationResult::success(
            issueUrl: 'https://github.com/org/repo/issues/1',
            notified: ['@user1', '@user2']
        );

        $resultWithoutNotifications = new EscalationResult(success: true);

        expect($resultWithNotifications->hasNotifications())->toBeTrue()
            ->and($resultWithoutNotifications->hasNotifications())->toBeFalse();
    });

    it('is readonly', function (): void {
        $result = EscalationResult::success(
            issueUrl: 'https://github.com/org/repo/issues/1',
            notified: ['@user1']
        );

        expect(fn () => $result->success = false)
            ->toThrow(Error::class);
    });
});
