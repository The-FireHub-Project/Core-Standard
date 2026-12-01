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
use FireHub\Core\Meta\Enum\IO\Storage\TransferSafety;

/**
 * ### Transfer-aware storage driver
 *
 * Provides safety assessments for transfers between storage locations.
 *
 * Allows storage drivers to identify dependencies and conflicts that cannot be determined through object identity
 * comparison alone.
 * @since 1.0.0
 */
interface TransferAware extends Driver {

    /**
     * ### Determines transfer safety
     *
     * Determines whether writing to the destination storage location may compromise the addressed source storage
     * object.
     *
     * The assessment is directional and does not perform any storage modifications.
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\IO\Storage\Path $source <p>
     * Logical source storage path.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Storage\Driver $destination_driver <p>
     * Storage driver addressing the destination location.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Storage\Path $destination <p>
     * Logical destination storage path.
     * </p>
     *
     * @return \FireHub\Core\Meta\Enum\IO\Storage\TransferSafety Safety of transferring the source object to the
     * destination location.
     */
    public function transferSafety (Path $source, Driver $destination_driver, Path $destination):TransferSafety;

}