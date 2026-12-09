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
 * ### Defines routing pattern specificity comparison capabilities
 *
 * Provides a mechanism for determining the relative specificity of routing patterns.
 *
 * Pattern specificity establishes matching precedence when multiple routing patterns satisfy the same
 * routing input.
 *
 * Comparison strategies operate independently of route registration, candidate selection, and handler
 * execution.
 * @since 1.0.0
 */
interface SpecificityComparator {

    /**
     * ### Compares routing pattern specificity
     *
     * Determines the relative specificity of two routing patterns according to the comparison strategy.
     *
     * Returns a negative integer when the first pattern is less specific, zero when both patterns have
     * equivalent specificity, or a positive integer when the first pattern is more specific.
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\Routing\Pattern $first <p>
     * First routing pattern.
     * </p>
     * @param \FireHub\Core\Boundary\Routing\Pattern $second <p>
     * Second routing pattern.
     * </p>
     *
     * @return int Relative routing pattern specificity.
     */
    public function compare (Pattern $first, Pattern $second):int;

}