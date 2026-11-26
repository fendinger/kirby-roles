<?php

use Fendinger\Roles\Compat;
use Kirby\Cms\App;
use Kirby\Toolkit\I18n;

require_once dirname(__DIR__, 2) . '/src/Compat.php';

return [
	'roles' => [
		'pattern' => 'roles',
		'action'  => function () {
			$kirby = App::instance();
			$roles = $kirby->roles();

			return [
				'component' => 'k-roles-view',
				'props'     => [
					'roles' => $roles->values(fn ($role) => [
						'id'          => $role->id(),
						'name'        => $role->name(),
						'title'       => Compat::escape($role->title()),
						'description' => Compat::escape($role->description() ?? ''),
						'link'        => '/roles/' . $role->id(),
					]),
				]
			];
		}
	],
	'role' => [
		'pattern' => 'roles/(:any)',
		'action'  => function (string $id) {
			$kirby = App::instance();
			$role  = $kirby->roles()->find($id);

			if (!$role) {
				return [
					'component' => 'k-error-view',
					'props'     => [
						'error' => t('role.notFound'),
					]
				];
			}

			$isAdmin = $role->isAdmin() || $role->isNobody();

			// all available permission categories/actions
			$defaults = (new \Kirby\Cms\Permissions(true))->toArray();

			// merge current role permissions on top of defaults
			$current = $role->permissions()->toArray();

			// settings button with dropdown options
			$buttons = [];
			if (!$isAdmin) {
				$buttons[] = Compat::viewButton(
					component: 'k-settings-view-button',
					class: 'k-settings-view-button',
					icon: 'cog',
					title: I18n::translate('settings'),
					options: [
						[
							'icon'   => 'edit',
							'text'   => I18n::translate('edit'),
							'dialog' => 'roles/' . $id . '/update',
						],
						'-',
						[
							'icon'   => 'trash',
							'text'   => I18n::translate('delete'),
							'dialog' => 'roles/' . $id . '/delete',
						],
					],
				);
			}

			return [
				'component'  => 'k-role-view',
				'breadcrumb' => [
					[
						'label' => $role->title(),
						'link'  => '/roles/' . $role->id(),
					]
				],
				'props' => [
					'role'        => $role->toArray(),
					'permissions' => $current,
					'defaults'    => $defaults,
					'buttons'     => $buttons,
				]
			];
		}
	]
];
