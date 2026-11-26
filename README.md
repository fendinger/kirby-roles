<img alt="Kirby Roles" src="https://github.com/user-attachments/assets/f609ef16-1573-4629-8d8a-a2e25339b7df" style="max-width: 100%;"/>

# Kirby Roles

A Panel plugin for Kirby 5 and Kirby 6 that adds a **Roles** menu item for managing user roles directly from the Panel. Create, edit, and delete roles with a visual permissions editor — no more manually editing YAML files.

Requires PHP 8.2 or newer. Kirby 6 itself requires PHP 8.3 or newer.

## Features

- **Panel area** with dedicated "Roles" menu item
- **List view** of all roles with icons and context menus
- **Detail view** with profile card (like the user view) and permissions editor
- **CRUD** — create, edit, and delete roles via dialogs
- **Permissions editor** using Kirby's native checkbox fields
- **Save/Cancel** using Kirby's standard `k-form-controls` component
- **Settings button** (cog icon) with edit/delete dropdown
- **Pencil on hover** for quick title editing (like pages/users)
- **Protection** — `admin` and `nobody` roles cannot be modified or deleted
- **Safety check** — roles with assigned users cannot be deleted
- **Admin only** — only admin users can manage roles
- **i18n** — English and German translations included
- **Dark mode** compatible

## Installation

### Composer

```
composer require fendinger/kirby-roles
```

### Manual

Download and copy this repository to `/site/plugins/kirby-roles`.

## Menu position

By default, the Roles menu item appears after the System entry. To place it above Users, add this to your `site/config/config.php`:

```php
return [
    'panel' => [
        'menu' => ['site', 'languages', 'roles', 'users', 'system']
    ]
];
```

## How it works

Roles in Kirby are defined as YAML blueprint files in `site/blueprints/users/`. This plugin provides a Panel UI to manage these files:

- **Creating** a role generates a new `site/blueprints/users/{name}.yml` file
- **Editing** updates the `title`, `description`, and `permissions` in that file
- **Deleting** removes the YAML file (only if no users are assigned to the role)

The `admin` role is built into Kirby and always exists, even without a blueprint file. It cannot be edited or deleted through this plugin.

## API routes

The plugin also registers API routes for programmatic access:

| Method | Pattern | Description |
|--------|---------|-------------|
| `GET` | `/api/roles` | List all roles |
| `GET` | `/api/roles/{id}` | Get a single role |
| `POST` | `/api/roles` | Create a new role |
| `PATCH` | `/api/roles/{id}` | Update a role |
| `DELETE` | `/api/roles/{id}` | Delete a role |

## Translations

The plugin ships with English and German translations. To add another language, create a new file in `translations/` and reference it in `index.php`:

```php
'translations' => [
    'en' => require __DIR__ . '/translations/en.php',
    'de' => require __DIR__ . '/translations/de.php',
    'fr' => require __DIR__ . '/translations/fr.php',
],
```

## Support

If you find this plugin useful, you can support the development:

[![Buy Me A Coffee](https://img.shields.io/badge/Buy%20Me%20A%20Coffee-support-yellow?style=flat-square&logo=buy-me-a-coffee)](https://buymeacoffee.com/fendinger)

## License

MIT

## Author

[fendinger.de](https://fendinger.de)
