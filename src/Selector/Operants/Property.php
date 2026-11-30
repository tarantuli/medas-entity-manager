<?php

declare(strict_types=1);

namespace Medas\EntityManager\Selector\Operants;

use Medas\EntityManager\Selector\Calculations\Calculation;

/**
 * Also a calculation, so it can be aggregated: Max::c(Property::c('role'))
 */
class Property implements Operant, Calculation
{
    public static function c(string $name, string|null $entity = null, string|null $joinAlias = null): static
    {
        return new static($name, $entity, $joinAlias);
    }

    /**
     * @param string|null $joinAlias the alias of the Join this property is read through, when the entity was joined
     *                               under one; $entity still names the entity, for its metadata
     */
    public function __construct(
        public string      $name,
        public string|null $entity = null,
        public string|null $joinAlias = null,
    )
    {
    }
}
