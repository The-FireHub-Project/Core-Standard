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

namespace FireHub\Core\Boundary\Compression;

use FireHub\Core\Meta\Enum\Compression\Format;

/**
 * ### Data decompressor contract
 *
 * Defines a mechanism for restoring binary data from a specific compressed data format.
 *
 * Implementations may use native runtime functions, external libraries, or custom decompression algorithms.
 * @since 1.0.0
 */
interface Decompressor {

    /**
     * ### Determines whether decompression is available
     *
     * Determines whether the implementation and its required dependencies are available in the current
     * execution environment.
     * @since 1.0.0
     *
     * @return bool True if decompression is available, false otherwise.
     */
    public function canDecompress ():bool;

    /**
     * ### Gets the compression format
     *
     * Identifies the compressed data format accepted by this implementation.
     * @since 1.0.0
     *
     * @return \FireHub\Core\Meta\Enum\Compression\Format Accepted compression format.
     */
    public function format ():Format;

    /**
     * ### Decompresses binary data
     *
     * Restores the original binary data from its compressed representation.
     *
     * Implementations must enforce the specified maximum output length and report decompression failures
     * through exceptions.
     * @since 1.0.0
     *
     * @param string $data <p>
     * Compressed binary data.
     * </p>
     * @param non-negative-int $max_length [optional] <p>
     * Maximum permitted length of the decompressed data in bytes.
     *
     * A value of 0 disables the explicit output length limit.
     * </p>
     *
     * @return string Decompressed binary data.
     */
    public function decompress (string $data, int $max_length = 0):string;

}