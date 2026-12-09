<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=7.0
 * @package Core
 */

namespace FireHub\Core\Boundary;

use FireHub\Core\Boundary\Routing\ {
    Matcher, Registry
};

/**
 * ### Defines routing capabilities
 *
 * Provides a unified interface for registering routes and identifying registered routes that satisfy supplied
 * routing input.
 *
 * The routing system coordinates route registration and matching independently of the underlying storage
 * representation, matching strategy, and transport-specific semantics.
 *
 * Handler resolution, handler execution, and result processing remain outside the responsibilities of
 * the routing system.
 * @since 1.0.0
 *
 * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 * @template-contravariant TInput
 * @template-covariant TResult of \FireHub\Core\Boundary\Routing\MatchResult<TRoute>
 *
 * @extends \FireHub\Core\Boundary\Routing\Registry<TRoute>
 * @extends \FireHub\Core\Boundary\Routing\Matcher<TInput, TResult>
 */
interface Routing extends Registry, Matcher {}