<?php

declare(strict_types=1);

namespace ConduitUI\Contracts;

use ConduitUI\ValueObjects\Result;
use ConduitUI\ValueObjects\ValidationResult;

/**
 * Validator - Ensures tool outputs are safe and correct.
 *
 * Used by tools that generate code or accept user input.
 * Validates results before they're used or persisted.
 *
 * Pattern from: Prefrontal Cortex TestGenerationValidator
 * Industry patterns: Pydantic validation, JSON Schema validation
 *
 * Example:
 * ```php
 * class TestGeneratorValidator implements Validator
 * {
 *     public function validate(Result $result): ValidationResult
 *     {
 *         $errors = [];
 *
 *         if ($this->containsDangerousCode($result->data['code'])) {
 *             $errors[] = 'Generated code contains dangerous patterns';
 *         }
 *
 *         if ($this->containsHardcodedSecrets($result->data['code'])) {
 *             $errors[] = 'Generated code contains hardcoded secrets';
 *         }
 *
 *         return empty($errors)
 *             ? ValidationResult::valid()
 *             : ValidationResult::invalid($errors);
 *     }
 * }
 * ```
 */
interface Validator
{
    /**
     * Validate tool execution result.
     *
     * Checks result for:
     * - Dangerous code patterns
     * - Hardcoded secrets
     * - Syntax errors
     * - Security vulnerabilities
     * - Business rule violations
     *
     * @param  Result  $result  The result to validate
     * @return ValidationResult Validation outcome with errors/warnings
     */
    public function validate(Result $result): ValidationResult;

    /**
     * Check for dangerous code patterns.
     *
     * Detects patterns like:
     * - `eval()`, `exec()`, `shell_exec()`
     * - SQL injection vulnerabilities
     * - XSS vulnerabilities
     * - Path traversal attempts
     * - Unrestricted file operations
     *
     * @param  string  $code  Code to check
     * @return bool True if dangerous patterns found
     */
    public function containsDangerousCode(string $code): bool;

    /**
     * Check for hardcoded secrets/credentials.
     *
     * Detects:
     * - API keys
     * - Passwords
     * - Tokens
     * - Private keys
     * - Database credentials
     *
     * @param  string  $code  Code to check
     * @return bool True if secrets found
     */
    public function containsHardcodedSecrets(string $code): bool;
}
