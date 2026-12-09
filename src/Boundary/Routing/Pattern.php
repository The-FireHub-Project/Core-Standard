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
 * ### Routing pattern
 *
 * Represents a routing expression used to identify a route.
 * @since 1.0.0
 */
interface Pattern {

    /**
     * ### Pattern signature
     *
     * Returns a canonical representation used to identify equivalent routing patterns.
     * @since 1.0.0
     *
     * @return non-empty-string Canonical pattern signature.
     */
    public function signature ():string;

}