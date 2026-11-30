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
use FireHub\Core\Meta\Enum\Media\MediaType as KnownMediaType;

/**
 * ### Internet media type
 *
 * Represents a complete Internet media type composed of a primary type and a subtype.
 *
 * Media types identify the format and nature of content independently of any transport protocol, storage system, or
 * processing mechanism.
 *
 * Supports predefined, custom, vendor-specific, and personal media types.
 *
 * Wildcard media ranges and media type parameters are intentionally unsupported.
 *
 * Media type comparisons are case-insensitive.
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\StringValue<non-empty-string>
 *
 * @link https://www.rfc-editor.org/rfc/rfc6838
 */
abstract readonly class MediaType extends StringValue {

    /**
     * ### Returns the primary media type
     * @since 1.0.0
     *
     * @return \FireHub\Core\Type\Media\Type Primary media type.
     */
    abstract public function type ():Type;

    /**
     * ### Returns the media subtype
     * @since 1.0.0
     *
     * @return \FireHub\Core\Type\Media\Subtype Media subtype.
     */
    abstract public function subtype ():Subtype;

    /**
     * ### Checks whether the media type is known
     * @since 1.0.0
     *
     * @return bool True if the media type is known, false otherwise.
     */
    abstract public function isKnown ():bool;

    /**
     * ### Returns the corresponding known media type
     *
     * Attempts to resolve the media type to a predefined Internet media type.
     * @since 1.0.0
     *
     * @return null|\FireHub\Core\Meta\Enum\Media\MediaType Known media type, or null if no corresponding enumeration
     * case exists.
     */
    abstract public function knownType ():?KnownMediaType;

}