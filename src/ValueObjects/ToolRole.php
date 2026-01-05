<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Tool Role - Single responsibility identifier for each tool in the ecosystem.
 *
 * Each tool performs exactly ONE role. This enum defines all possible roles.
 *
 * Pattern from: User's role definition conversation
 * Industry patterns: String enums for domain modeling, single responsibility principle
 */
enum ToolRole: string
{
    /**
     * Music Role - Provide context and ambiance through music/audio.
     * Example: Spotify, Apple Music
     */
    case MUSIC = 'music';

    /**
     * Intake Role - Receive and classify work requests.
     * Example: GitHub Issues, Linear, Email inbox
     */
    case INTAKE = 'intake';

    /**
     * Attempt Role - Try solution implementations.
     * Example: Git commits, code fixes, test generation
     */
    case ATTEMPT = 'attempt';

    /**
     * Submission Role - Propose solutions for review.
     * Example: Pull requests, code reviews
     */
    case SUBMISSION = 'submission';

    /**
     * Validation Role - Validate quality and correctness.
     * Example: Tests, linters, security scans
     */
    case VALIDATION = 'validation';

    /**
     * Delivery Role - Deploy and ship solutions.
     * Example: CI/CD, deployment tools
     */
    case DELIVERY = 'delivery';

    /**
     * Memory Role - Store and retrieve knowledge.
     * Example: Vector databases, knowledge bases
     */
    case MEMORY = 'memory';

    /**
     * Analysis Role - Analyze and reason about problems.
     * Example: LLMs, AI services
     */
    case ANALYSIS = 'analysis';

    /**
     * Get human-readable description of this role.
     */
    public function description(): string
    {
        return match ($this) {
            self::MUSIC => 'Provide context and ambiance through music/audio',
            self::INTAKE => 'Receive and classify work requests',
            self::ATTEMPT => 'Try solution implementations',
            self::SUBMISSION => 'Propose solutions for review',
            self::VALIDATION => 'Validate quality and correctness',
            self::DELIVERY => 'Deploy and ship solutions',
            self::MEMORY => 'Store and retrieve knowledge',
            self::ANALYSIS => 'Analyze and reason about problems',
        };
    }
}
