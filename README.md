<p align="left">
  <img src="https://img.shields.io/packagist/v/blcklab/panulat-cli?style=flat-square" alt="Packagist version" />
  <img src="https://img.shields.io/packagist/dm/blcklab/panulat-cli?style=flat-square" alt="downloads" />
  <img src="https://github.com/blcklab/panulat-core/actions/workflows/ci.yml/badge.svg" alt="CI" />
  <img src="https://img.shields.io/github/license/blcklab/panulat-cli?v=2" alt="license" />
</p>


# Panulat CLI

`blcklab/panulat-cli` is the optional developer CLI for Panulat projects.

It provides scaffolding commands without adding them to `panulat-core`, helping keep the core small and focused.

## Install

```bash
composer require --dev blcklab/panulat-cli
```

## Usage

Run commands from the root of a Panulat project:

```bash
php black make:controller UserController
php black make:middleware AuthMiddleware
php black make:model User
php black make:resource UserResource
php black make:migration create_users_table
php black make:seeder UserSeeder
```

`black` can also run core framework commands:

```bash
php black migrate
php black db:seed
php black optimize
```

## Related Packages

* `blcklab/panulat-core` — framework core
* `blcklab/panulat` — starter API project
* `blcklab/panulat-jwt` — optional JWT authentication package

## License

MIT
