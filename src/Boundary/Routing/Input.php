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

namespace FireHub\Core\Boundary\Routing;

/**
 * ### Routing input
 *
 * Represents a normalized input provided to a routing engine for route candidate selection and pattern matching.
 *
 * Routing input may expose both a complete textual representation and a segmented representation.
 *
 * Input normalization and segmentation are performed before the input is provided to the routing engine.
 * @since 1.0.0
 */
interface Input {

    /**
     * ### Input value
     *
     * Returns the complete textual representation of the routing input.
     * @since 1.0.0
     *
     * @return string Routing input value.
     */
    public function value ():string;

    /**
     * ### Input segments
     *
     * Returns the segmented representation of the routing input, or null when segmentation is unavailable.
     *
     * An empty list represents a valid segmented input containing no segments.
     * @since 1.0.0
     *
     * @return null|list<string> Routing input segments.
     */
    public function segments ():?array;

    /**
     * ### Checks whether the input is segmented
     * @since 1.0.0
     *
     * @return bool True if a segmented representation is available, false otherwise.
     */
    public function isSegmented ():bool;

}