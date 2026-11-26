<?php

namespace Fendinger\Roles;

use Kirby\Cms\App;
use Kirby\Toolkit\Escape;

class Compat
{
	public static function isV6(): bool
	{
		return (int)App::version() >= 6;
	}

	/**
	 * Kirby 5 renders several Panel strings as HTML.
	 * Kirby 6 escapes plain strings itself, so pre-escaped
	 * text would show up as entities.
	 */
	public static function escape(string|null $value): string
	{
		$value ??= '';

		if (static::isV6() === true) {
			return $value;
		}

		return Escape::html($value);
	}

	/**
	 * Kirby 6 moved view buttons to Kirby\Panel\Ui\Button.
	 * The Kirby 5 class still exists there only as a deprecated alias.
	 */
	public static function viewButton(
		string $component = 'k-view-button',
		string|null $class = null,
		string|null $icon = null,
		string|array|null $title = null,
		array|string|null $options = null,
	): array {
		$button = class_exists(\Kirby\Panel\Ui\Button\ViewButton::class) === true
			? \Kirby\Panel\Ui\Button\ViewButton::class
			: \Kirby\Panel\Ui\Buttons\ViewButton::class;

		return (new $button(
			component: $component,
			class: $class,
			icon: $icon,
			title: $title,
			options: $options,
		))->render();
	}
}
