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

use FireHub\Core\Boundary\IO\Storage\Driver;

/**
 * ### Capacity-Aware Storage Driver
 *
 * Represents a storage driver capable of providing information about its storage capacity, available space, or used
 * space.
 *
 * All storage space measurements are expressed in bytes.
 * @since 1.0.0
 */
interface CapacityAware extends Driver {

    /**
     * ### Gets the total storage capacity
     *
     * Returns the total capacity of the storage resource represented by the driver.
     * @since 1.0.0
     *
     * @return null|non-negative-int Total storage capacity in bytes, or null if unknown, unavailable, or unlimited.
     */
    public function capacity ():?int;

    /**
     * ### Gets the available storage space
     *
     * Returns the storage space available for additional data.
     * @since 1.0.0
     *
     * @return null|non-negative-int Available storage space in bytes, or null if unknown, unavailable, or unlimited.
     */
    public function freeSpace ():?int;

    /**
     * ### Gets the used storage space
     *
     * Returns the amount of storage space occupied within the storage resource represented by the driver.
     * @since 1.0.0
     *
     * @return null|non-negative-int Used storage space in bytes, or null if unavailable or unknown.
     */
    public function usedSpace ():?int;

}