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
 * ### Defines route registration capabilities
 *
 * Provides a mechanism for registering routes and accessing the registered route definitions independently of
 * their underlying storage representation.
 *
 * Implementations determine how registered routes are organized and how conflicting or duplicate route
 * definitions are handled.
 *
 * The registry does not perform route matching or handler execution.
 * @since 1.0.0
 *
 * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 */
interface Registry {

    /**
     * ### Registers a route
     *
     * Adds the supplied route definition to the registry according to the registration rules defined by
     * the implementation.
     * @since 1.0.0
     *
     * @param TRoute $route <p>
     * Route to register.
     * </p>
     *
     * @return void
     */
    public function add (Route $route):void;

    /**
     * ### Returns all registered routes
     *
     * Provides access to the registered route definitions independently of their underlying storage
     * representation or internal indexing strategy.
     * @since 1.0.0
     *
     * @return iterable<TRoute> Registered routes.
     */
    public function routes ():iterable;

}