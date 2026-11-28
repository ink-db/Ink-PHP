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

namespace InkPhp\utils;

use Closure;
use Iterator;
use function get_object_vars;

final class Utils {

	private function __construct() {

	}

	public static function stringifyObject(object $member) : Iterator {
		foreach (get_object_vars($member) as $key => $value) {
			yield ((string) $key) => $value;
		}
	}

	/**
	 * @return mixed
	 */
	public static function assumeNotThrowing(Closure $callback, string $context = "") {
		try {
			return $callback();
		}catch (\Throwable $non_expected){
			throw new AssumptionFailedError("Asumption Failed: $context", 0, $non_expected);
		}
	}

}
