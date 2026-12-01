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

namespace FireHub\Core\Meta\Enum\IO\Storage;

/**
 * ### Storage transfer safety
 *
 * Represents whether writing to a destination storage location can compromise the source storage object during a
 * transfer.
 *
 * Safety assessments do not guarantee protection against concurrent storage modifications.
 * @since 1.0.0
 */
enum TransferSafety {

    /**
     * ### Safe transfer
     *
     * No conflicting storage dependency has been identified, and the available information is enough to permit the
     * transfer.
     * @since 1.0.0
     */
    case SAFE;

    /**
     * ### Unsafe transfer
     *
     * Writing to the destination may compromise the source storage object.
     * @since 1.0.0
     */
    case UNSAFE;

    /**
     * ### Unknown transfer safety
     *
     * Available storage information is not enough to determine whether the transfer can be performed safely.
     * @since 1.0.0
     */
    case UNKNOWN;

}