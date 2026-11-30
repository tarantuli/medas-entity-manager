<?php

declare(strict_types=1);

namespace Medas\EntityManager\Interfaces;

/**
 * An ownership filter that decides whether the caller may have its entity joined into a query on another entity, to
 * filter or sort on its properties ("suppliers.name" on products). Its filters and conditions only restrict a query on
 * its own entity; a join would otherwise reach rows the caller may not read, and a filter or sort on them reveals
 * their values one comparison at a time.
 */
interface GuardsJoins extends OwnershipFilter
{
    public function allowsJoins(): bool;
}
