# AGENTS.md

Guidance for AI coding agents in this repo.

## Stack

Symfony bundle (`symfony-bundle` package type). PHP 8.2+, Symfony 6.2 to 8; CI runs the tests on 6.2, 6.4, 7.0, 7.4, 8.0 and 8.2, the first and the newest minor of each major. Tests: PHPUnit in `tests/`; the functional tests boot the bundle in a small test kernel (`tests/Fixtures`) and send real requests through it.

## Commands

Dev tools live in `tools/` as a separate Composer install (php-cs-fixer, phpstan + extensions). Use Composer scripts from repo root:

- `composer install` then `composer test` — run the PHPUnit suite (PHPUnit is a root dev dependency, not a tool)
- `composer tools:install` — install dev tools into `tools/vendor`
- `composer lint` — php-cs-fixer check + phpstan (read-only)
- `composer fix` — apply php-cs-fixer fixes
- `composer phpstan` — static analysis (no baseline: fix new errors instead of recording them)
- `composer php-cs-fixer:check` / `composer php-cs-fixer:fix`

Direct binaries also work: `tools/vendor/bin/phpstan analyse`, `tools/vendor/bin/php-cs-fixer fix`.

PHPStan config: `phpstan.dist.neon`. PHP-CS-Fixer config: `.php-cs-fixer.dist.php` (uses `iwf-web/php-coding-standard`).

## Architecture

Goal: reject oversized JSON request bodies (HashDos protection) before controller runs.

Flow:

1. `EventSubscriber/JsonRequestCheckSubscriber` listens on `KernelEvents::CONTROLLER` and delegates to `Check/JsonRequestCheckersChain`.
2. Chain iterates registered `JsonRequestCheckerInterface` services. Each checker reports `supports()` then returns a `JsonRequestCheckResult`.
3. Invalid result → chain throws (default `JsonRequestValidationException`, or `getCustomExceptionClass()` from result, e.g. `PayloadTooLargeException`).
4. `EventSubscriber/JsonRequestValidationExceptionSubscriber` (priority 10) catches those exceptions and emits a `JsonResponse` (413 for payload-too-large, else exception's status code).

### DI wiring (compiler passes — registered in `src/IWFWebJsonRequestCheckBundle.php`, whose name Symfony Flex derives from the namespace)

- `JsonRequestCheckersPass`: collects services tagged `iwf.jsonRequestChecker` and calls `JsonRequestCheckersChain::addChecker()` for each. Throws `LogicException` if none found.
- `MaxContentLengthValuePass`: wires `Provider/MaxContentLengthValueProvider` value sources.

Service config: `src/Resources/config/services.yaml`. Bundle extension: `DependencyInjection/IWFJsonRequestCheckExtension`. Config schema: `DependencyInjection/Configuration` → `iwf_json_request_check.default_max_content_length`.

### Per-route limit

Controllers declare overrides via `#[JsonRequestCheck(maxJsonContentSize: 1024)]` (`src/Attribute/JsonRequestCheck.php`). Falls back to `default_max_content_length` config when absent. `MaxContentLengthChecker` reads the resolved value from `MaxContentLengthValueProvider`.

### Adding a new checker

1. Implement `Check/JsonRequestCheckerInterface` (`supports(Request)`, `check(Request): JsonRequestCheckResult`).
2. Register service and tag with `iwf.jsonRequestChecker` (autoconfiguration does it for every class that implements the interface). `#[JsonRequestChecker(priority: …)]` has no effect, nothing reads it.
3. Optionally set custom exception class on the result for tailored HTTP status.

### Old `IWF` namespace

`legacy/` keeps the names from before 1.2 working until 2.0, each deprecated; `src/` must not use them, apart from `MaxContentLengthValuePass` reading the old attribute.

- `legacy/autoload.php` (Composer `files`, so it works with an authoritative class map): `class_alias()` up front for the exceptions, the services, the result and the checker interface, which `catch`/`instanceof`/type declarations compare by name without loading; an autoloader for the rest, including the `DependencyInjection` classes.
- `legacy/IWFJsonRequestCheckBundle.php`, `legacy/Attribute/*.php`: loaded on use, each triggers a deprecation; the old `JsonRequestCheck` only in its constructor, because Symfony loads the class in every app. The old bundle class is a subclass, which keeps its bundle name and lets both be registered. The old `JsonRequestCheck` attribute is a class of its own, since `getAttributes()` matches the written name and an alias would not be found.
- `src/Resources/config/services.yaml`: the old service IDs as deprecated aliases. `LegacyServiceIdsPass` carries over what an app defines, aliases or decorates under an old ID.
- `ContentLengthMismatchException` also accepts the constructor arguments of 1.1.
- `legacy/deprecated-names.php`: never executed, only marks the up-front aliases `@deprecated` for IDEs. Not analysed by PHPStan, which refuses the stubs extending `final` classes.
- Tests: `tests/Functional/LegacyNamespaceTest.php`, with the controller in `tests/Fixtures/LegacyController/`.

## Planned for 2.0

Marked in the code where the work is: `git grep 'v2.0'`.

## Release

`release-please` driven (`.github/release-please-manifest.json`, `.github/release-please-config.json`). Conventional Commits required.

## Known quirks

- `JsonRequestCheckersChain::$checkers` lacks a typed property declaration (commented `TODO currently php 7 syntax`). Don't "modernize" without a reason.
