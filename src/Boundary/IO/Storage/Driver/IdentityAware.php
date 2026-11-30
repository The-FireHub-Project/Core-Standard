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

use FireHub\Core\Boundary\IO\Storage\ {
    Driver, Path
};
use FireHub\Core\Meta\Enum\IO\Storage\IdentityRelation;

/**
 * ### Identity-Aware Storage Driver
 *
 * Represents a storage driver capable of identifying the underlying storage object independently of its registered
 * disk name.
 *
 * Object identities are opaque identifiers intended for comparison rather than direct object access.
 * @since 1.0.0
 */
interface IdentityAware extends Driver {

    /**
     * ### Gets the identity of a storage object
     *
     * Returns a canonical identifier representing the storage object addressed by the given logical path.
     *
     * The object does not need to exist for its identity to be determined.
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the storage object.
     * </p>
     *
     * @return null|non-empty-string Canonical object identity, or null if the identity cannot be reliably determined.
     */
    public function identity (Path $path):?string;

    /**
     * ### Compares the identity of two storage objects
     *
     * Determines the relationship between a storage object addressed by this driver and a storage object addressed
     * by another identity-aware driver.
     *
     * The addressed objects do not need to exist for their identities to be compared.
     *
     * Different identity strings alone do not guarantee that the addressed storage locations are distinct.
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the storage object addressed by this driver.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Storage\Driver\IdentityAware $other <p>
     * Identity-aware storage driver addressing the other storage object.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Storage\Path $other_path <p>
     * Logical path of the storage object addressed by the other driver.
     * </p>
     *
     * @return \FireHub\Core\Meta\Enum\IO\Storage\IdentityRelation Relationship between the addressed storage objects.
     */
    public function compareIdentity (Path $path, IdentityAware $other, Path $other_path):IdentityRelation;

}