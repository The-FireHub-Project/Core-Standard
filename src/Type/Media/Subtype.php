<?php declare(strict_types = 1);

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

namespace FireHub\Core\Type\Media;

use FireHub\Core\Type\StringValue;

/**
 * ### Media subtype
 *
 * Represents the subtype component of an Internet media type.
 *
 * Supports standard, vendor-specific, personal, and custom media subtypes, including structured syntax suffixes.
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\StringValue<non-empty-string>
 */
abstract readonly class Subtype extends StringValue {

    /**
     * ### Checks whether a structured syntax suffix is present
     * @since 1.0.0
     *
     * @return bool True if a structured syntax suffix is present, false otherwise.
     */
    abstract public function hasSuffix ():bool;

    /**
     * ### Returns the structured syntax suffix
     *
     * Returns the normalized component following the final plus character without verifying its registration status.
     * @since 1.0.0
     *
     * @return null|non-empty-string Structured syntax suffix, or null if no non-empty suffix is present.
     */
    abstract public function suffix ():?string;

    /**
     * ### Returns the media subtype without its structured syntax suffix
     *
     * Returns the complete media subtype if no structured syntax suffix is present.
     * @since 1.0.0
     *
     * @return non-empty-string Media subtype without its structured syntax suffix.
     */
    abstract public function base ():string;

}