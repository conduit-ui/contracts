<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Contracts\Roles;

use ConduitUI\Contracts\Roles\DeliveryHandler;
use ConduitUI\ValueObjects\Result;
use ConduitUI\Tests\Contracts\ToolContractTest;

/**
 * Abstract test case for DeliveryHandler implementations.
 *
 * Extend this class to automatically validate your DeliveryHandler implementation.
 */
abstract class DeliveryHandlerContractTest extends ToolContractTest
{
    /**
     * Get valid deployment configuration for testing.
     *
     * @return array<string, mixed>
     */
    abstract protected function getValidDeploymentConfig(): array;

    /** @test */
    public function it_implements_delivery_handler_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(DeliveryHandler::class);
    }

    /** @test */
    public function it_deploys_successfully(): void
    {
        $config = $this->getValidDeploymentConfig();

        $result = $this->tool->deploy($config);

        expect($result)->toBeASuccessfulResult()
            ->and($result->data)->toHaveKey('deployment_id');
    }

    /** @test */
    public function it_performs_health_check_after_deployment(): void
    {
        $config = $this->getValidDeploymentConfig();
        $deployResult = $this->tool->deploy($config);

        $healthResult = $this->tool->healthCheck($deployResult->data['deployment_id']);

        expect($healthResult)->toBeInstanceOf(Result::class)
            ->and($healthResult->data)->toHaveKey('status');
    }

    /** @test */
    public function it_rolls_back_failed_deployment(): void
    {
        $config = $this->getValidDeploymentConfig();
        $deployResult = $this->tool->deploy($config);

        $rollbackResult = $this->tool->rollback($deployResult->data['deployment_id']);

        expect($rollbackResult)->toBeASuccessfulResult();
    }

    /** @test */
    public function it_validates_deployment_config_before_deploying(): void
    {
        $invalidConfig = [];

        $result = $this->tool->deploy($invalidConfig);

        expect($result)->toBeAFailedResult();
    }

    /** @test */
    public function it_reports_deployment_progress(): void
    {
        $config = $this->getValidDeploymentConfig();
        $deployResult = $this->tool->deploy($config);

        expect($deployResult->metadata)->toHaveKey('progress')
            ->and($deployResult->metadata['progress'])->toBeArray();
    }

    /** @test */
    public function it_handles_deployment_failure_gracefully(): void
    {
        $config = array_merge(
            $this->getValidDeploymentConfig(),
            ['force_failure' => true]
        );

        $result = $this->tool->deploy($config);

        if (! $result->success) {
            expect($result->error)->toBeInstanceOf(\Throwable::class)
                ->and($result->message)->not->toBeEmpty();
        }
    }

    /** @test */
    public function it_verifies_deployment_before_finalizing(): void
    {
        $config = $this->getValidDeploymentConfig();
        $deployResult = $this->tool->deploy($config);

        $verificationResult = $this->tool->verify($deployResult->data['deployment_id']);

        expect($verificationResult)->toBeInstanceOf(Result::class);
    }
}
