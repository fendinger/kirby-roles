<?php

use Kirby\Toolkit\I18n;

return function ($kirby) {
	return [
		'icon'    => 'bolt',
		'label'   => I18n::translate('roles'),
		'menu'    => true,
		'dialogs' => require __DIR__ . '/roles/dialogs.php',
		'views'   => require __DIR__ . '/roles/views.php',
	];
};
