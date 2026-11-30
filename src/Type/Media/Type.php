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
use FireHub\Core\Meta\Enum\Media\Type as KnownType;

/**
 * ### Primary media type
 *
 * Represents the primary type component of an Internet media type independently of any transport protocol or storage
 * system.
 *
 * Supports both predefined and custom primary media types.
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\StringValue<non-empty-string>
 */
abstract readonly class Type extends StringValue {

    /**
     * ### Checks whether the primary media type is known
     * @since 1.0.0
     *
     * @return bool True if the primary media type is known, false otherwise.
     */
    abstract public function isKnown ():bool;

    /**
     * ### Returns the corresponding known primary media type
     * @since 1.0.0
     *
     * @return null|\FireHub\Core\Meta\Enum\Media\Type Known primary media type, or null if no corresponding
     * enumeration case exists.
     */
    abstract public function knownType ():?KnownType;

}