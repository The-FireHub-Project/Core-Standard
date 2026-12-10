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

use FireHub\Core\Boundary\Type\DataStructure\Collection;
use FireHub\Core\Boundary\Type\DataStructure\Classification\ {
    Associative, Hierarchical
};
use FireHub\Core\Boundary\Capability\ {
    Access\KeyAccess, Access\PathAccess,
    Conversion\Arrayable,
};

/**
 * ### Defines the configuration contract
 *
 * A configuration represents a read-only hierarchical organization of configuration values accessible through
 * individual keys and hierarchical paths.
 *
 * Configuration provides a consistent mechanism for accessing configuration values independently of their underlying
 * sources, storage representations, loading strategies, and resolution processes.
 *
 * The configuration contract does not prescribe a particular storage implementation or expose capabilities for
 * modifying configuration values, aggregating sources, or constructing configuration instances.
 * @since 1.0.0
 *
 * @template TKey of array-key
 * @template TPath
 * @template TValue of null|scalar|array<array-key, mixed>
 *
 * @extends \FireHub\Core\Boundary\Type\DataStructure\Collection<TKey, TValue>
 * @extends \FireHub\Core\Boundary\Capability\Access\KeyAccess<TKey, TValue>
 * @extends \FireHub\Core\Boundary\Capability\Access\PathAccess<TPath, TValue>
 * @extends \FireHub\Core\Boundary\Capability\Conversion\Arrayable<TKey, TValue>
 */
interface Configuration extends Associative, Hierarchical, Collection, KeyAccess, PathAccess, Arrayable {}