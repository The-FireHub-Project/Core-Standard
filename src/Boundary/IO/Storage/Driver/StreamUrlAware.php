<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=7.4
 * @package Core
 */

namespace FireHub\Core\Boundary\IO\Storage\Driver;

use FireHub\Core\Boundary\IO\Storage\ {
    Driver, Path
};

/**
 * ### Stream URL-aware storage driver
 *
 * Provides a PHP stream-compatible location for an existing stored object.
 *
 * The returned location may be a physical filesystem path or a URL supported by a registered PHP stream wrapper.
 *
 * The returned location is intended for read operations and does not imply that the caller can modify the stored
 * object.
 *
 * This capability does not represent a public HTTP URL and does not guarantee that the location is accessible
 * outside the current PHP runtime.
 * @since 1.0.0
 */
interface StreamUrlAware extends Driver {

    /**
     * ### Gets a PHP stream-compatible URL
     *
     * Returns a location that PHP can open to read the specified stored object.
     *
     * The stored object must exist.
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the existing stored object.
     * </p>
     *
     * @return non-empty-string PHP stream-compatible location of the stored object.
     */
    public function streamUrl (Path $path):string;

}