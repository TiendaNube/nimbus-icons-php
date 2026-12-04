# Project context

Context for people, automations and AI agents (including security scanners) working on this repository.

## What this is

`tiendanube-nimbus/icons` is a small PHP library that returns [Nimbus](https://github.com/TiendaNube/nimbus-icons) SVG icons as inline markup. Its whole public API is one method:

```php
Nimbus\Icon::get(string $name, int $size = 16, string $color = 'currentColor'): string
```

- `src/NimbusIcons/Icon.php`: the library.
- `src/static/nimbus-icons/*.svg`: the icon files, read from disk at runtime.
- `config.php`: defines `SRC_PATH` and `STATIC_PATH`.
- `src/example.php`: local demo page listing every icon.
- `tests/IconTest.php`: dependency-free tests, run with `php tests/IconTest.php`.

## How it is distributed and deployed

- Distributed **only as a Composer package**. Applications install it with `composer require tiendanube-nimbus/icons` and run it inside their own process.
- **This repository is not hosted or deployed anywhere.** There is no server, container, or public environment running it. It has no network endpoints, no database, no authentication, no secrets and no user data.
- `docker-compose.yml` exists only to preview `src/example.php` on a developer machine. It binds to `127.0.0.1` and mounts the repo read-only. It is not used in any shared or production environment.

## Security model

The risk sits in the applications that consume the library: they may pass user-controlled values to `Icon::get()`, and they print its output directly into HTML. So the library treats every argument as untrusted:

- `$name` must match `^[a-zA-Z0-9][a-zA-Z0-9_-]*$`, and the resolved path (`realpath`) must stay inside `src/static/nimbus-icons/`. This blocks path traversal (CRK-9896).
- `$color` must be a keyword from an allow-list (`currentColor`, `inherit`, `transparent`, `none` and the CSS named colors, case-insensitive) or a hex color (`#rgb`, `#rgba`, `#rrggbb`, `#rrggbbaa`), and is HTML-encoded before it goes into the `fill` attribute. This blocks attribute injection / XSS (CRK-9897).
- Invalid `$name` or `$color` throws `InvalidArgumentException`. The message does not echo the input. An unknown but valid name returns `''`.
- `$size` is typed `int`, so it cannot carry markup.
- The SVG files are trusted: they are copied from the Nimbus design system repository and are never uploaded or generated at runtime.

## Working on it

- Keep `Icon::get()` backward compatible where possible: consuming applications call it directly.
- Any change to input handling must keep the validations above and add a case to `tests/IconTest.php`.
- When adding icons, use names that match the pattern above and add them to the table in `readme.md`.
- Release by tagging a new version and bumping `version` in `composer.json`.
