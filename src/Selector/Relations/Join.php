<?php

declare(strict_types=1);

namespace Medas\EntityManager\Selector\Relations;

class Join implements Relation
{
    public static function c(
        string      $targetEntity,
        string|null $sourceProperty = null,
        string|null $targetProperty = null,
        string|null $alias = null,
    ): static
    {
        return new static($targetEntity, $sourceProperty, $targetProperty, $alias);
    }

    /**
     * @param string|null $alias the name the joined store goes by in the query. With one, the same entity can be
     *                           joined more than once, through different properties (a task's assignee and its
     *                           account are both accounts); its properties are then named with Property's
     *                           $joinAlias. Without one, the join goes by its store's own name.
     */
    public function __construct(
        public string      $targetEntity,
        public string|null $sourceProperty = null,
        public string|null $targetProperty = null,
        public string|null $alias = null,
    )
    {
    }
}
