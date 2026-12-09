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

use Closure;

/**
 * ### Routing route
 *
 * Represents a registered route that associates a routing pattern with an executable handler.
 *
 * Each route provides a canonical signature that identifies its structural identity within a routing registry.
 *
 * Route signatures may incorporate additional routing characteristics beyond the associated pattern signature.
 * @since 1.0.0
 *
 * @template-covariant TPattern of Pattern
 */
interface Route {

    /**
     * ### Route pattern
     * @since 1.0.0
     *
     * @return TPattern Pattern associated with the route.
     */
    public function pattern ():Pattern;

    /**
     * ### Route handler
     * @since 1.0.0
     *
     * @return Closure|class-string|array{class-string, non-empty-string} Handler associated with the route.
     */
    public function handler ():Closure|string|array;

    /**
     * ### Route signature
     *
     * Returns a canonical representation used to identify structurally equivalent routes within a routing
     * registry.
     *
     * The signature may incorporate additional routing characteristics beyond the associated pattern
     * signature.
     *
     * The signature must remain stable throughout the registered lifetime of the route.
     * @since 1.0.0
     *
     * @return non-empty-string Canonical route signature.
     */
    public function signature ():string;

}