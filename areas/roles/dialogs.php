<?php

use Fendinger\Roles\Compat;
use Kirby\Cms\App;
use Kirby\Data\Data;
use Kirby\Filesystem\Dir;
use Kirby\Filesystem\F;
use Kirby\Toolkit\I18n;

require_once dirname(__DIR__, 2) . '/src/Compat.php';

return [
	'role.create' => [
		'pattern' => 'roles/create',
		'load'    => function () {
			return [
				'component' => 'k-form-dialog',
				'props'     => [
					'fields' => [
						'name' => [
							'label'    => I18n::translate('role.name'),
							'type'     => 'text',
							'required' => true,
							'help'     => I18n::translate('role.name.help'),
							'counter'  => false,
						],
						'title' => [
							'label' => I18n::translate('title'),
							'type'  => 'text',
						],
						'description' => [
							'label' => I18n::translate('description'),
							'type'  => 'text',
						]
					],
					'submitButton' => I18n::translate('create'),
					'value' => [
						'name'        => '',
						'title'       => '',
						'description' => '',
					]
				]
			];
		},
		'submit' => function () {
			$kirby   = App::instance();
			$request = $kirby->request();

			if ($kirby->user()?->isAdmin() !== true) {
				throw new Exception(t('role.admin.only'));
			}

			$name        = $request->get('name');
			$title       = $request->get('title', '');
			$description = $request->get('description', '');

			$name = strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $name ?? ''));

			if (empty($name)) {
				throw new Exception(t('role.name.required'));
			}

			if ($name === 'admin' || $name === 'nobody') {
				throw new Exception(t('role.name.reserved'));
			}

			$dir = $kirby->root('blueprints') . '/users';
			Dir::make($dir);
			$file = $dir . '/' . $name . '.yml';

			if (F::exists($file)) {
				throw new Exception(t('role.name.duplicate'));
			}

			$data = [
				'fields' => [
					'hidden' => [
						'type' => 'hidden'
					]
				]
			];
			if (!empty($title)) {
				$data['title'] = $title;
			}
			if (!empty($description)) {
				$data['description'] = $description;
			}

			Data::write($file, $data);

			return [
				'event'    => 'role.create',
				'redirect' => '/roles/' . $name,
			];
		}
	],

	'role.update' => [
		'pattern' => 'roles/(:any)/update',
		'load'    => function (string $id) {
			$kirby = App::instance();
			$role  = $kirby->roles()->find($id);

			if (!$role) {
				throw new Exception(t('role.notFound'));
			}

			$file = $kirby->root('blueprints') . '/users/' . $id . '.yml';
			$data = F::exists($file) ? Data::read($file) : [];

			return [
				'component' => 'k-form-dialog',
				'props'     => [
					'fields' => [
						'title' => [
							'label' => I18n::translate('title'),
							'type'  => 'text',
						],
						'description' => [
							'label' => I18n::translate('description'),
							'type'  => 'text',
						]
					],
					'submitButton' => I18n::translate('save'),
					'value' => [
						'title'       => $data['title'] ?? $role->title(),
						'description' => $data['description'] ?? ($role->description() ?? ''),
					]
				]
			];
		},
		'submit' => function (string $id) {
			$kirby   = App::instance();
			$request = $kirby->request();

			if ($kirby->user()?->isAdmin() !== true) {
				throw new Exception(t('role.admin.only'));
			}

			if ($id === 'admin' || $id === 'nobody') {
				throw new Exception(t('role.protected'));
			}

			$file = $kirby->root('blueprints') . '/users/' . $id . '.yml';
			$data = F::exists($file) ? Data::read($file) : [];

			$title       = $request->get('title');
			$description = $request->get('description');

			if ($title !== null) {
				$data['title'] = $title;
			}
			if ($description !== null) {
				$data['description'] = $description;
			}

			Dir::make(dirname($file));
			Data::write($file, $data);

			return [
				'event' => 'role.update',
			];
		}
	],

	'role.delete' => [
		'pattern' => 'roles/(:any)/delete',
		'load'    => function (string $id) {
			$kirby = App::instance();
			$role  = $kirby->roles()->find($id);

			if (!$role) {
				throw new Exception(t('role.notFound'));
			}

			if ($id === 'admin' || $id === 'nobody') {
				throw new Exception(t('role.protected'));
			}

			return [
				'component' => 'k-remove-dialog',
				'props'     => [
					'text' => tt('role.delete.confirm', [
						'title' => Compat::escape($role->title()),
					])
				]
			];
		},
		'submit' => function (string $id) {
			$kirby = App::instance();

			if ($kirby->user()?->isAdmin() !== true) {
				throw new Exception(t('role.admin.only'));
			}

			if ($id === 'admin' || $id === 'nobody') {
				throw new Exception(t('role.protected'));
			}

			$usersWithRole = $kirby->users()->filter(
				fn ($user) => $user->role()->name() === $id
			);

			if ($usersWithRole->count() > 0) {
				throw new Exception(
					tt('role.delete.users', ['count' => $usersWithRole->count()])
				);
			}

			$file = $kirby->root('blueprints') . '/users/' . $id . '.yml';

			if (F::exists($file)) {
				F::remove($file);
			}

			return [
				'event'    => 'role.delete',
				'redirect' => '/roles',
			];
		}
	],
];
