<?php

declare(strict_types=1);

namespace Medas\EntityManager\Exceptions;

use Medas\Core\{Exceptions\BaseException, Interfaces\BadRequestException};

/**
 * A create or update gives null to a field whose property does not allow it, such as
 * a required relation. A mistake in the request, so it is refused as such (a 400 with
 * its message identifier) rather than failing later as an invalid property type.
 */
class PropertyCannotBeNull extends BaseException implements BadRequestException
{
    public function __construct(string $entity, string $field)
    {
        // The short class name, as in the rest-request-handler's refusals.
        parent::__construct(substr(strrchr('\\' . $entity, '\\'), 1), $field);
    }

    public function pattern(): string
    {
        return 'the %s field %s cannot be empty';
    }
}
