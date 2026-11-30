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

use FireHub\Core\Boundary\IO\Storage\Driver;

/**
 * ### Capability-aware storage driver
 *
 * Allows a storage driver to dynamically restrict its declared capabilities according to its configuration or
 * underlying storage driver.
 *
 * Capability availability does not replace the requirement to implement the corresponding capability contract.
 * @since 1.0.0
 */
interface CapabilityAware extends Driver {

    /**
     * ### Determines whether a storage capability is supported
     *
     * A capability can only be supported if the storage driver implements the corresponding capability contract and
     * permits its use.
     * @since 1.0.0
     *
     * @param class-string<\FireHub\Core\Boundary\IO\Storage\Driver> $capability <p>
     * Storage driver capability contract.
     * </p>
     *
     * @return bool True if the storage capability is supported, false otherwise.
     */
    public function supports (string $capability):bool;

}