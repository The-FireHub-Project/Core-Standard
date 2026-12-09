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
 * ### Named routing registry
 *
 * Extends route registration capabilities with symbolic route name lookup.
 *
 * Registered route names must be unique within the registry.
 *
 * Routes without assigned names remain accessible through the standard route registration capabilities.
 * @since 1.0.0
 *
 * @template TRoute of \FireHub\Core\Boundary\Routing\Route<\FireHub\Core\Boundary\Routing\Pattern>
 *
 * @extends \FireHub\Core\Boundary\Routing\Registry<TRoute>
 */
interface NamedRegistry extends Registry {

    /**
     * ### Finds a route by its name
     *
     * Returns the registered route associated with the specified symbolic name, or null if no corresponding
     * route exists.
     * @since 1.0.0
     *
     * @param \FireHub\Core\Boundary\Routing\Route\Name $name <p>
     * Symbolic route name.
     * </p>
     *
     * @return null|TRoute Registered route associated with the specified name.
     */
    public function findByName (Name $name):?Route;

}