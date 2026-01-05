<?php

declare(strict_types=1);

use ConduitUI\Contracts\KnowledgeAware;
use ConduitUI\Contracts\Observable;
use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\Context;
use ConduitUI\ValueObjects\Result;
use ConduitUI\ValueObjects\ToolRole;

expect()->extend('toBeAValidConduitTool', function () {
    return $this
        ->toBeInstanceOf(Tool::class)
        ->toBeInstanceOf(Observable::class)
        ->toBeInstanceOf(KnowledgeAware::class)
        ->and($this->value->role())->toBeInstanceOf(ToolRole::class)
        ->and($this->value->getProviderName())->toBeString()->not->toBeEmpty();
});

expect()->extend('toHaveRole', function (ToolRole $expectedRole) {
    return $this
        ->and($this->value->role())->toBe($expectedRole);
});

expect()->extend('toBeAvailable', function () {
    return $this
        ->and($this->value->isAvailable())->toBeTrue();
});

expect()->extend('toBeUnavailable', function () {
    return $this
        ->and($this->value->isAvailable())->toBeFalse();
});

expect()->extend('toExecuteSuccessfully', function (Context $context) {
    $result = $this->value->execute($context);

    return $this
        ->and($result)->toBeInstanceOf(Result::class)
        ->and($result->success)->toBeTrue()
        ->and($result->error)->toBeNull();
});

expect()->extend('toFailExecution', function (Context $context) {
    $result = $this->value->execute($context);

    return $this
        ->and($result)->toBeInstanceOf(Result::class)
        ->and($result->success)->toBeFalse();
});

expect()->extend('toEmitStartedEvent', function (Context $context) {
    $this->value->emitStarted($context);

    return $this;
});

expect()->extend('toEmitCompletedEvent', function (Result $result) {
    $this->value->emitCompleted($result);

    return $this;
});

expect()->extend('toEmitFailedEvent', function (\Throwable $exception) {
    $this->value->emitFailed($exception);

    return $this;
});

expect()->extend('toRecordToKnowledge', function (Result $result) {
    $this->value->recordToKnowledge($result);

    return $this;
});

expect()->extend('toLoadContextFromKnowledge', function (string $collection) {
    $context = $this->value->loadContext($collection);

    return $this
        ->and($context)->toBeInstanceOf(Context::class);
});

expect()->extend('toQueryKnowledge', function (array $criteria) {
    $result = $this->value->queryKnowledge($criteria);

    return $this
        ->and($result)->toHaveKey('results')
        ->and($result)->toHaveKey('metadata');
});

expect()->extend('toBeASuccessfulResult', function () {
    return $this
        ->toBeInstanceOf(Result::class)
        ->and($this->value->success)->toBeTrue()
        ->and($this->value->error)->toBeNull();
});

expect()->extend('toBeAFailedResult', function () {
    return $this
        ->toBeInstanceOf(Result::class)
        ->and($this->value->success)->toBeFalse();
});

expect()->extend('toHaveResultMessage', function (string $expectedMessage) {
    return $this
        ->and($this->value->message)->toBe($expectedMessage);
});

expect()->extend('toHaveResultData', function () {
    return $this
        ->and($this->value->data)->not->toBeNull()
        ->and($this->value->data)->toBeArray();
});

expect()->extend('toHaveResultError', function () {
    return $this
        ->and($this->value->error)->toBeInstanceOf(\Throwable::class);
});

expect()->extend('toBeAValidContext', function (ToolRole $expectedRole) {
    return $this
        ->toBeInstanceOf(Context::class)
        ->and($this->value->role())->toBe($expectedRole)
        ->and($this->value->toArray())->toBeArray();
});

expect()->extend('toRequestConsent', function (Context $context) {
    $optionSet = $this->value->requestConsent($context);

    return $this
        ->and($optionSet)->toHaveKey('prompt')
        ->and($optionSet)->toHaveKey('options')
        ->and($optionSet['options'])->toBeArray()->not->toBeEmpty();
});

expect()->extend('toExecuteWithConsent', function (Context $context, string $userChoice) {
    $result = $this->value->executeWithConsent($context, $userChoice);

    return $this
        ->and($result)->toBeInstanceOf(Result::class);
});

expect()->extend('toValidateSuccessfully', function ($target) {
    $validationResult = $this->value->validate($target);

    return $this
        ->and($validationResult->isValid)->toBeTrue()
        ->and($validationResult->violations)->toBeEmpty();
});

expect()->extend('toFailValidation', function ($target) {
    $validationResult = $this->value->validate($target);

    return $this
        ->and($validationResult->isValid)->toBeFalse()
        ->and($validationResult->violations)->not->toBeEmpty();
});

expect()->extend('toHaveViolation', function (string $expectedMessage) {
    return $this
        ->and($this->value->violations)->toContain($expectedMessage);
});

expect()->extend('toOrchestrate', function (Context $context) {
    $result = $this->value->orchestrate($context);

    return $this
        ->and($result)->toBeInstanceOf(Result::class);
});

expect()->extend('toDiagnose', function (\Throwable $exception) {
    $diagnosis = $this->value->diagnose($exception);

    return $this
        ->and($diagnosis)->toHaveKey('issue')
        ->and($diagnosis)->toHaveKey('suggestedFixes')
        ->and($diagnosis['suggestedFixes'])->toBeArray();
});

expect()->extend('toEscalate', function (\Throwable $exception) {
    $escalationResult = $this->value->escalate($exception);

    return $this
        ->and($escalationResult)->toHaveKey('success')
        ->and($escalationResult)->toHaveKey('issueUrl');
});
