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
 * ### Defines routing parameter constraint capabilities
 *
 * Represents a restriction applied to a textual routing parameter to determine whether its value is acceptable
 * during route matching.
 *
 * Implementations define the validation criteria and provide conversion of accepted values into their corresponding
 * scalar representation.
 *
 * The constraint operates independently of the routing transport, pattern representation, and matching strategy.
 * @since 1.0.0
 *
 * @template-covariant TValue of scalar
 */
interface Constraint {

    /**
     * ### Checks whether a value satisfies the constraint
     *
     * Determines whether the supplied textual value satisfies the validation criteria defined by the constraint
     * without converting its representation.
     * @since 1.0.0
     *
     * @param string $value <p>
     * Textual value to evaluate.
     * </p>
     *
     * @return bool True if the value satisfies the constraint.
     */
    public function matches (string $value):bool;

    /**
     * ### Converts a value to its corresponding scalar representation
     *
     * Transforms the supplied textual value into the scalar representation defined by the constraint.
     *
     * The supplied value must satisfy the constraint before conversion.
     * @since 1.0.0
     *
     * @param string $value <p>
     * Textual value to convert.
     * </p>
     *
     * @return TValue Converted scalar value.
     */
    public function convert (string $value):int|float|string|bool;

}