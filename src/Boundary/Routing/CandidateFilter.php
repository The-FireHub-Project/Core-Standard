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
 * ### Defines routing candidate filtering capabilities
 *
 * Provides a mechanism for determining whether an individual routing candidate is eligible for evaluation against
 * the supplied routing input.
 *
 * Candidate filters may introduce additional matching criteria independently of the associated routing pattern.
 *
 * Filtering operates independently of pattern matching, parameter extraction, route prioritization, and handler
 * execution.
 * @since 1.0.0
 *
 * @template-contravariant TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 * @template-contravariant TInput of \FireHub\Core\Boundary\Routing\Input
 */
interface CandidateFilter {

    /**
     * ### Checks whether a routing candidate is eligible for matching
     *
     * Evaluates additional routing criteria to determine whether the supplied route may participate in the pattern
     * matching process.
     * @since 1.0.0
     *
     * @param TRoute $route <p>
     * Routing candidate to evaluate.
     * </p>
     * @param TInput $input <p>
     * Routing input associated with the candidate evaluation.
     * </p>
     *
     * @return bool True if the routing candidate is eligible for matching, false otherwise.
     */
    public function accepts (Route $route, Input $input):bool;

}