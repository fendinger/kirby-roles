<?php

use Kirby\Cms\App;
use Kirby\Data\Data;
use Kirby\Filesystem\Dir;
use Kirby\Filesystem\F;

App::plugin('fendinger/roles', [
	'areas' => [
		'roles' => require __DIR__ . '/areas/roles.php'
	],
	'translations' => [
		'en' => require __DIR__ . '/translations/en.php',
		'de' => require __DIR__ . '/translations/de.php',
	],
	'api' => [
		'routes' => [
			[
				'pattern' => 'roles',
				'method'  => 'GET',
				'action'  => function () {
					$kirby = App::instance();

					if ($kirby->user()?->isAdmin() !== true) {
						throw new Exception(t('role.admin.only'));
					}

					$roles = $kirby->roles();

					return $roles->values(fn ($role) => [
						'id'          => $role->id(),
						'name'        => $role->name(),
						'title'       => $role->title(),
						'description' => $role->description(),
					]);
				}
			],
			[
				'pattern' => 'roles/(:any)',
				'method'  => 'GET',
				'action'  => function (string $id) {
					$kirby = App::instance();

					if ($kirby->user()?->isAdmin() !== true) {
						throw new Exception(t('role.admin.only'));
					}

					$role  = $kirby->roles()->find($id);

					if (!$role) {
						throw new Exception(t('role.notFound'));
					}

					$file = $kirby->root('blueprints') . '/users/' . $id . '.yml';
					$data = [];

					if (F::exists($file)) {
						$data = Data::read($file);
					}

					return [
						'id'          => $role->id(),
						'name'        => $role->name(),
						'title'       => $data['title'] ?? $role->title(),
						'description' => $data['description'] ?? $role->description(),
						'permissions' => $data['permissions'] ?? [],
					];
				}
			],
			[
				'pattern' => 'roles',
				'method'  => 'POST',
				'action'  => function () {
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
						'status' => 'ok',
						'role'   => [
							'id'   => $name,
							'name' => $name,
							'title' => $title ?: ucfirst($name),
						]
					];
				}
			],
			[
				'pattern' => 'roles/(:any)',
				'method'  => 'PATCH',
				'action'  => function (string $id) {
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

					$title = $request->get('title');
					$description = $request->get('description');
					$permissions = $request->get('permissions');

					if ($title !== null) {
						$data['title'] = $title;
					}
					if ($description !== null) {
						$data['description'] = $description;
					}
					if ($permissions !== null) {
						$data['permissions'] = $permissions;
					}

					Dir::make(dirname($file));
					Data::write($file, $data);

					return ['status' => 'ok'];
				}
			],
			[
				'pattern' => 'roles/(:any)',
				'method'  => 'DELETE',
				'action'  => function (string $id) {
					$kirby = App::instance();

					if ($kirby->user()?->isAdmin() !== true) {
						throw new Exception(t('role.admin.only'));
					}

					if ($id === 'admin' || $id === 'nobody') {
						throw new Exception(t('role.protected'));
					}

					$usersWithRole = $kirby->users()->filter(fn ($user) => $user->role()->name() === $id);

					if ($usersWithRole->count() > 0) {
						throw new Exception(
							tt('role.delete.users', ['count' => $usersWithRole->count()])
						);
					}

					$file = $kirby->root('blueprints') . '/users/' . $id . '.yml';

					if (F::exists($file)) {
						F::remove($file);
					}

					return ['status' => 'ok'];
				}
			]
		]
	]
]);
