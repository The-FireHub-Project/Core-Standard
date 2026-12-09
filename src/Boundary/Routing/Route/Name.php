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

namespace FireHub\Core\Boundary\Routing\Route;

/**
 * ### Routing route name
 *
 * Represents a symbolic name used to identify a registered route independently of its structural signature.
 *
 * Route names must remain stable throughout the registered lifetime of the associated route.
 * @since 1.0.0
 */
interface Name {

    /**
     * ### Route name value
     * @since 1.0.0
     *
     * @return non-empty-string Route name value.
     */
    public function value ():string;

}