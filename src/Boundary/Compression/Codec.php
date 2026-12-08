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

namespace FireHub\Core\Boundary\Compression;

/**
 * ### Bidirectional compression codec contract
 *
 * Combines compression and decompression capabilities for a specific compressed data format.
 *
 * Implementations may provide different availability conditions for compression and decompression.
 *
 * Consumers requiring only one operation should depend on Compressor or Decompressor instead.
 * @since 1.0.0
 */
interface Codec extends Compressor, Decompressor {}