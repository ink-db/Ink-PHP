<?php

/*
 *
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU Lesser General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  @author Ink
 *  @link https://www.github.com/ink-db
 *
 *
 */

declare(strict_types=1);

namespace inkphp\utils;

use Error;

/**
 * This exception should be thrown in places where something is assumed to be true, but the type system does not provide
 * a guarantee. This makes static analysers happy and makes sure that the server will crash properly if any assumption
 * does not hold.
 */
final class AssumptionFailedError extends Error
{
}
