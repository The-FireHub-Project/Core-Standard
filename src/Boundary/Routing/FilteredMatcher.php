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
 * ### Defines filtered route matching capabilities
 *
 * Provides route matching operations with additional candidate filtering criteria.
 *
 * Candidate filtering allows consumers to restrict matching operations without modifying registered routes or their
 * associated routing patterns.
 * @since 1.0.0
 *
 * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 * @template TInput of \FireHub\Core\Boundary\Routing\Input
 * @template-covariant TResult of \FireHub\Core\Boundary\Routing\MatchResult<TRoute>
 */
interface FilteredMatcher {

    /**
     * ### Matches the most specific accepted route
     *
     * Evaluates routing candidates accepted by the supplied candidate filtering strategy and returns the most
     * specific successful routing match.
     * @since 1.0.0
     *
     * @param TInput $input <p>
     * Routing input to evaluate.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\CandidateFilter<TRoute, TInput> $filter <p>
     * Candidate filtering strategy.
     * </p>
     *
     * @return null|TResult Most specific successful routing match.
     */
    public function matchFiltered (Input $input, CandidateFilter $filter):?MatchResult;

    /**
     * ### Matches all accepted routes
     *
     * Retrieves all successful routing matches accepted by the supplied candidate filtering strategy.
     *
     * Returns empty iterable when no accepted route satisfies the routing input.
     * @since 1.0.0
     *
     * @param TInput $input <p>
     * Routing input to evaluate.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\CandidateFilter<TRoute, TInput> $filter <p>
     * Candidate filtering strategy.
     * </p>
     *
     * @return iterable<TResult> Successful accepted routing matches.
     */
    public function matchAllFiltered (Input $input, CandidateFilter $filter):iterable;

}