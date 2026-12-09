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

namespace FireHub\Core\Boundary\Routing;

/**
 * ### Defines routing pattern matching capabilities
 *
 * Provides a strategy for evaluating an individual route against the supplied routing input.
 *
 * Implementations determine whether the associated routing pattern is supported and whether the input satisfies
 * its matching criteria.
 *
 * Successful matches may include extracted, validated, and converted routing parameter values.
 *
 * Pattern matching strategies operate independently of route registration, candidate selection, route prioritization,
 * and handler execution.
 * @since 1.0.0
 */
interface PatternMatcher {

    /**
     * ### Checks whether the routing pattern is supported
     *
     * Determines whether the matching strategy supports the supplied routing pattern implementation.
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\Routing\Pattern $pattern <p>
     * Routing pattern to evaluate.
     * </p>
     *
     * @return bool True if the routing pattern is supported, false otherwise.
     */
    public function supports (Pattern $pattern):bool;

    /**
     * ### Matches an individual route against the supplied input
     *
     * Evaluates the routing pattern associated with the supplied route and returns a successful match result
     * when the input satisfies its matching criteria.
     *
     * Returns null when the routing pattern is unsupported or the input does not satisfy its matching criteria.
     * @since 1.0.0
     *
     * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
     *
     * @param TRoute $route <p>
     * Routing route to evaluate.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\Input $input <p>
     * Routing input to evaluate.
     * </p>
     *
     * @return null|\FireHub\Core\Boundary\Routing\MatchResult<TRoute> Result of a successful route match.
     */
    public function match (Route $route, Input $input):?MatchResult;

}