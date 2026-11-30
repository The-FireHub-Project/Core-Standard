<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.1
 * @package Core
 */

namespace FireHub\Core\Boundary\IO\Storage\Driver;

use FireHub\Core\Boundary\IO\Storage\ {
    Driver, Path
};
use FireHub\Core\Meta\Enum\Hash\Algorithm;
use FireHub\Core\Type\Hash\Digest;

/**
 * ### Checksum-Aware Storage Driver
 *
 * Represents a storage driver capable of retrieving or calculating checksums of stored objects.
 *
 * A checksum represents the complete contents of a stored object using a specified hashing algorithm.
 * @since 1.0.0
 */
interface ChecksumAware extends Driver {

    /**
     * ### Gets the checksum of a stored object
     *
     * Retrieves or calculates a checksum representing the complete contents of the stored object.
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     * @param \FireHub\Core\Meta\Enum\Hash\Algorithm $algorithm [optional] <p>
     * Hashing algorithm used to calculate the checksum.
     * </p>
     *
     * @return \FireHub\Core\Type\Hash\Digest Checksum of the stored object.
     */
    public function checksum (Path $path, Algorithm $algorithm = Algorithm::SHA256):Digest;

}