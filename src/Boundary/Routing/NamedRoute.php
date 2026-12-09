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

use FireHub\Core\Boundary\Routing\Route\Name;

/**
 * ### Named routing route
 *
 * Represents a routing that supports an optional symbolic name.
 *
 * Route names allow registered routes to be retrieved independently of their routing patterns and structural
 * signatures.
 *
 * A route may remain unnamed when no symbolic identifier is required.
 * @since 1.0.0
 *
 * @template-covariant TPattern of \FireHub\Core\Boundary\Routing\Pattern
 *
 * @extends \FireHub\Core\Boundary\Routing\Route<TPattern>
 */
interface NamedRoute extends Route {

    /**
     * ### Route name
     *
     * Returns the symbolic route name when configured, or null for unnamed routes.
     * @since 1.0.0
     *
     * @return null|\FireHub\Core\Boundary\Routing\Route\Name Route name.
     */
    public function name ():?Name;

    /**
     * ### Checks whether the route is named
     * @since 1.0.0
     *
     * @return bool True if the route has an assigned name, false otherwise.
     */
    public function isNamed ():bool;

}