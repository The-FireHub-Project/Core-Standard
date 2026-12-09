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
 * ### Represents the result of a successful route match
 *
 * Associates a matched route with the parameters extracted and converted during the matching process.
 *
 * The result provides access to routing information without exposing the underlying matching strategy,
 * storage mechanism, or transport-specific execution details.
 * @since 1.0.0
 *
 * @template-covariant TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 */
interface MatchResult {

    /**
     * ### Returns the matched route
     *
     * Provides the route selected during the matching process.
     * @since 1.0.0
     *
     * @return TRoute Matched route.
     */
    public function route ():Route;

    /**
     * ### Checks whether a matched parameter exists
     *
     * Determines whether a parameter with the specified name was extracted during the matching process.
     * @since 1.0.0
     *
     * @param non-empty-string $name <p>
     * Parameter name.
     * </p>
     *
     * @return bool True if the parameter exists.
     */
    public function hasParameter (string $name):bool;

    /**
     * ### Returns a matched parameter
     *
     * Retrieves the value associated with the specified parameter name.
     * @since 1.0.0
     *
     * @param non-empty-string $name <p>
     * Parameter name.
     * </p>
     *
     * @return null|scalar Parameter value, or null if the parameter does not exist.
     */
    public function parameter (string $name):null|int|float|string|bool;

    /**
     * ### Returns all matched parameters
     *
     * Provides the parameters extracted during the matching process, including values converted according to
     * their associated constraints.
     * @since 1.0.0
     *
     * @return array<non-empty-string, scalar> Matched parameters indexed by their names.
     */
    public function parameters ():array;

}