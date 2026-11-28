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

use Closure;
use Throwable;
use function get_object_vars;

final class Utils
{
	private function __construct()
	{
		// NOOP
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function stringifyObject(object $member) : array
	{
		$result = [];
		foreach (get_object_vars($member) as $key => $value) {
			$result[(string) $key] = $value;
		}
		return $result;
	}

	/**
	 * @template TReturn
	 * @param Closure(): TReturn $callback
	 * @return TReturn
	 */
	public static function assumeNotThrowing(Closure $callback, string $context = '') : mixed
	{
		try {
			return $callback();
		} catch (Throwable $nonExpected) {
			throw new AssumptionFailedError("Assumption Failed: $context", $nonExpected->getCode(), $nonExpected);
		}
	}
}
