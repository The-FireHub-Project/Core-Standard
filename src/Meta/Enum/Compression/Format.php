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

namespace FireHub\Core\Meta\Enum\Compression;

/**
 * ### Data compression format
 *
 * Identifies standardized compressed data formats independently of their underlying implementations,
 * configuration, and execution environments.
 * @since 1.0.0
 */
enum Format:string {

    /**
     * ### GZIP compressed data format
     * @since 1.0.0
     *
     * @link https://www.rfc-editor.org/rfc/rfc1952 RFC 1952
     */
    case GZIP = 'gzip';

    /**
     * ### Zlib compressed data format
     * @since 1.0.0
     *
     * @link https://www.rfc-editor.org/rfc/rfc1950 RFC 1950
     */
    case ZLIB = 'zlib';

    /**
     * ### Raw DEFLATE compressed data format
     * @since 1.0.0
     *
     * @link https://www.rfc-editor.org/rfc/rfc1951 RFC 1951
     */
    case DEFLATE = 'deflate';

    /**
     * ### Brotli compressed data format
     * @since 1.0.0
     *
     * @link https://www.rfc-editor.org/rfc/rfc7932 RFC 7932
     */
    case BROTLI = 'brotli';

    /**
     * ### Zstandard compressed data format
     * @since 1.0.0
     *
     * @link https://www.rfc-editor.org/rfc/rfc8878 RFC 8878
     */
    case ZSTANDARD = 'zstandard';

}