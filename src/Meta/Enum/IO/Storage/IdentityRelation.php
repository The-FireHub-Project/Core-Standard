<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.1
 * @package Core
 */

namespace FireHub\Core\Meta\Enum\IO\Storage;

/**
 * ### Storage Object Identity Relation
 *
 * Represents the relationship between the identities of two addressed storage objects.
 *
 * Distinguishes confirmed identity equality, confirmed identity inequality, and relationships that cannot be
 * reliably determined.
 * @since 1.0.0
 */
enum IdentityRelation {

    /**
     * ### Same
     *
     * Both storage addresses identify the same storage location.
     * @since 1.0.0
     */
    case SAME;

    /**
     * ### Distinct
     *
     * Both storage addresses are confirmed to identify distinct storage locations.
     * @since 1.0.0
     */
    case DISTINCT;

    /**
     * ### Unknown
     *
     * The relationship between the storage addresses cannot be reliably determined.
     * @since 1.0.0
     */
    case UNKNOWN;

}