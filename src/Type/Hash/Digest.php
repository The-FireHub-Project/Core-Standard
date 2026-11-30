<?php declare(strict_types=1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.2
 * @package Core
 */

namespace FireHub\Core\Type\Hash;

use FireHub\Core\Type\StringValue;
use FireHub\Core\Meta\Enum\Hash\Algorithm;

/**
 * ### Hash digest
 *
 * Represents an immutable hash digest associated with the algorithm used to generate it.
 *
 * A digest represents the result of a hashing operation independently of the original data source, hashing
 * implementation, or processing mechanism.
 *
 * The digest value is represented as a complete lowercase hexadecimal string.
 *
 * Digest identity is determined by both the hashing algorithm and the hexadecimal value.
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\StringValue<non-empty-lowercase-string>
 */
abstract readonly class Digest extends StringValue {

    /**
     * ### Returns the hashing algorithm
     * @since 1.0.0
     *
     * @return \FireHub\Core\Meta\Enum\Hash\Algorithm Hashing algorithm associated with the digest.
     */
    abstract public function algorithm():Algorithm;

}