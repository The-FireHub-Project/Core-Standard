<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.0
 * @package Core
 */

namespace FireHub\Core\Boundary\IO\Storage\Driver;

use FireHub\Core\Boundary\IO\Storage\ {
    Driver, Path
};
use FireHub\Core\Type\Media\MediaType;

/**
 * ### MIME type-aware storage driver
 *
 * Represents a storage driver capable of determining the Internet media type of stored objects.
 *
 * The detection mechanism is implementation-specific and may use object contents, stored metadata, or storage
 * provider capabilities.
 *
 * Media type detection does not guarantee that the stored object conforms to the detected media type.
 * @since 1.0.0
 */
interface MimeTypeAware extends Driver {

    /**
     * ### Returns the MIME type of stored object
     *
     * Returns null if the media type cannot be determined.
     *
     * A generic media type such as application/octet-stream is considered a valid detection result.
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return null|\FireHub\Core\Type\Media\MediaType Detected Internet media type, or null if it cannot be determined.
     */
    public function mimeType (Path $path):?MediaType;

}