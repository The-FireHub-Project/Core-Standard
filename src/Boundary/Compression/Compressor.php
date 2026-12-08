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
 * ### Data compressor contract
 *
 * Defines a mechanism for compressing binary data into a specific compressed data format.
 *
 * Implementations may use native runtime functions, external libraries, or custom compression algorithms.
 *
 * Compression configuration and implementation availability are managed by concrete implementations.
 * @since 1.0.0
 */
interface Compressor {

    /**
     * ### Determines whether compression is available
     *
     * Determines whether the implementation and its required dependencies are available in the current
     * execution environment.
     * @since 1.0.0
     *
     * @return bool True if compression is available, false otherwise.
     */
    public function canCompress ():bool;

    /**
     * ### Gets the compression format
     *
     * Identifies the compressed data format produced by this implementation.
     * @since 1.0.0
     *
     * @return \FireHub\Core\Meta\Enum\Compression\Format Produced compression format.
     */
    public function format ():Format;

    /**
     * ### Compresses binary data
     *
     * Transforms the supplied data into its compressed representation using the format provided by this
     * implementation.
     *
     * The supplied data is treated as a sequence of bytes without character-encoding conversion.
     *
     * Implementations must report compression failures through exceptions.
     * @since 1.0.0
     *
     * @param string $data <p>
     * Binary data to compress.
     * </p>
     *
     * @return string Compressed binary data.
     */
    public function compress (string $data):string;

}