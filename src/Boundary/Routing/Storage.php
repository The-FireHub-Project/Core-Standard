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

use FireHub\Core\Boundary\Capability\Freezable;

/**
 * ### Defines routing storage capabilities
 *
 * Provides storage and retrieval of registered routes according to an implementation-specific indexing
 * and organization strategy.
 *
 * Implementations may optimize candidate retrieval through associative, hierarchical, sequential, or other
 * underlying data structures without exposing their internal representation.
 *
 * Candidate retrieval does not guarantee a successful route match. The final evaluation of routing criteria
 * remains the responsibility of the matching strategy.
 *
 * Once frozen, the storage must prevent further route registration while preserving access to registered routes.
 * @since 1.0.0
 *
 * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 * @template-contravariant TInput
 *
 * @extends \FireHub\Core\Boundary\Routing\Registry<TRoute>
 */
interface Storage extends Registry, Freezable {

    /**
     * ### Returns potential route candidates
     *
     * Retrieves registered routes that may satisfy the supplied routing input according to the indexing
     * and retrieval strategy defined by the implementation.
     *
     * The returned candidates must include all registered routes that could satisfy the supplied input but may also
     * include routes that are rejected during the matching process.
     * @since 1.0.0
     *
     * @param TInput $input <p>
     * Routing input used to retrieve potential candidates.
     * </p>
     *
     * @return iterable<TRoute> Potential route candidates.
     */
    public function candidates (mixed $input):iterable;

}