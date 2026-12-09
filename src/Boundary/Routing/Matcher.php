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
 * ### Defines route matching capabilities
 *
 * Provides a mechanism for identifying a registered route that satisfies the supplied routing input according
 * to the matching criteria defined by the implementation.
 *
 * The matching strategy determines how routing patterns are evaluated, how competing routes are prioritized,
 * and how routing parameters are extracted and converted.
 *
 * Implementations operate independently of handler execution and transport-specific response processing.
 * @since 1.0.0
 *
 * @template-contravariant TInput
 * @template-covariant TResult of \FireHub\Core\Boundary\Routing\MatchResult<\FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>>
 */
interface Matcher {

    /**
     * ### Matches a route against the supplied input
     *
     * Evaluates the supplied routing input against registered routes and returns the result of a successful
     * match according to the matching strategy.
     *
     * Returns null when no registered route satisfies the matching criteria.
     * @since 1.0.0
     *
     * @param TInput $input <p>
     * Routing input to evaluate.
     * </p>
     *
     * @return null|TResult Result of a successful route match, or null if no matching route exists.
     */
    public function match (mixed $input):?MatchResult;

}