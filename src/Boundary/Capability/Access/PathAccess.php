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

namespace FireHub\Core\Boundary\Capability\Access;

use FireHub\Core\Type\Maybe;

/**
 * ### Defines path-based access to values
 *
 * Path access provides read-only access to values identified by their paths within a hierarchical structure.
 *
 * The capability defines the fundamental operations for determining whether a path exists and retrieving the value
 * associated with it, without prescribing how paths are represented, resolved, or how the underlying values are
 * stored and organized.
 * @since 1.0.0
 *
 * @template TPath
 * @template TValue
 */
interface PathAccess {

    /**
     * ### Determines whether a path exists
     * @since 1.0.0
     *
     * @param TPath $path <p>
     * The path to check.
     * </p>
     *
     * @return bool True if a value exists at the specified path, false otherwise.
     */
    public function hasPath (mixed $path):bool;

    /**
     * ### Returns the value associated with the specified path
     * @since 1.0.0
     *
     * @param TPath $path <p>
     * The path whose value should be returned.
     * </p>
     *
     * @return \FireHub\Core\Type\Maybe<TValue> The associated value, or an empty Maybe if the path does not exist.
     */
    public function getPath (mixed $path):Maybe;

}