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
 * ### Defines multiple route matching capabilities
 *
 * Extends individual route matching capabilities with support for retrieving multiple successful routing matches.
 *
 * Multiple route matching allows consumers to inspect all matching routes independently of their relative specificity.
 *
 * The order of returned matches is determined by the implementation.
 * @since 1.0.0
 *
 * @template-contravariant TInput
 * @template-covariant TResult of \FireHub\Core\Boundary\Routing\MatchResult<\FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>>
 *
 * @extends \FireHub\Core\Boundary\Routing\Matcher<TInput, TResult>
 */
interface MultiMatcher extends Matcher {

    /**
     * ### Matches all eligible routes
     *
     * Retrieves all successful routing matches associated with the supplied routing input.
     *
     * Returns empty iterable when no registered route satisfies the routing input.
     * @since 1.0.0
     *
     * @param TInput $input <p>
     * Routing input to evaluate.
     * </p>
     *
     * @return iterable<TResult> Successful routing matches.
     */
    public function matchAll (mixed $input):iterable;

}