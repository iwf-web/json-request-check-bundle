# IWF JSON Request Check Bundle

This Symfony bundle protects against HashDos attacks by limiting the size of JSON requests.

[![License](https://img.shields.io/github/license/iwf-web/json-request-check-bundle)](LICENSE.txt)
[![Contributor Covenant](https://img.shields.io/badge/Contributor%20Covenant-2.0-4baaaa)][code-of-conduct]
[![Version](https://img.shields.io/packagist/v/iwf-web/json-request-check-bundle?label=latest%20release)][packagist]
[![Version (including pre-releases)](https://img.shields.io/packagist/v/iwf-web/json-request-check-bundle?include_prereleases&label=latest%20pre-release)][packagist]
[![Downloads on Packagist](https://img.shields.io/packagist/dt/iwf-web/json-request-check-bundle)][packagist]
[![Required PHP version](https://img.shields.io/packagist/php-v/iwf-web/json-request-check-bundle)][packagist]

## Getting Started

These instructions will help you install this library in your project and tell you how to use it.

### Prerequisites

- PHP 8.2 or higher
- Symfony 6.2 to 8 (Symfony 8 needs PHP 8.4)
- Composer for dependency management

### Installing

#### Step 1: Install Package

```bash
composer require iwf-web/json-request-check-bundle
```

#### Step 2: Register Bundle (without Symfony Flex)

[Symfony Flex](https://symfony.com/doc/current/setup/flex.html) registers the bundle for you. Without it, add the bundle to `config/bundles.php`, otherwise nothing is checked:

```php
// config/bundles.php
return [
    // ...
    IWFWeb\JsonRequestCheckBundle\IWFWebJsonRequestCheckBundle::class => ['all' => true],
];
```

### Configuration

Create a configuration file at `config/packages/iwf_json_request_check.yaml`:

```yaml
iwf_json_request_check:
    default_max_content_length: 10240 # Default: 10KB
```

Alternatively, you can define the default value as an environment variable in your `.env` file:

```dotenv
# .env or .env.local
IWF_JSON_REQUEST_CHECK_DEFAULT_MAX_LENGTH=10240
```

and then use it in your configuration file:

```yaml
# config/packages/iwf_json_request_check.yaml
iwf_json_request_check:
    default_max_content_length: '%env(int:IWF_JSON_REQUEST_CHECK_DEFAULT_MAX_LENGTH)%'
```

To have a clue about size you can find a file with a JSON of **4kb** in the examples:
[example-payload-4kb.json](examples/files/example-payload-4kb.json)

### Usage

Every JSON `POST` request to a controller is checked against `default_max_content_length`, without any attribute. Add `#[JsonRequestCheck]` only to give a route its own limit.

#### Give a Route Its Own Limit

```php
<?php

namespace App\Controller\Api;

use IWFWeb\JsonRequestCheckBundle\Attribute\JsonRequestCheck;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class ApiController extends AbstractController
{
    #[Route('/api/endpoint', methods: [Request::METHOD_POST])]
    #[JsonRequestCheck(maxJsonContentSize: 1024)] // Limits to 1KB for this route
    public function apiEndpoint(Request $request): object
    {
        // Your code here...
        return $this->json(['status' => 'success']);
    }
}
```

The controller has to be an autoconfigured service, which is the default in a Symfony app, otherwise the attribute has no effect.

#### How It Works

1. When a JSON request is sent to your controller, the `JsonRequestCheckSubscriber` checks the size of the request.
2. If the size exceeds the value specified in the `JsonRequestCheck` attribute, an HTTP 413 (Payload Too Large) Exception is triggered.
3. If no specific value is provided for the route, the global default value from the configuration is used.
4. If the `Content-Length` header does not match the body, an HTTP 400 (Bad Request) is returned.

Only `POST` requests with a JSON body are checked: a JSON content type (`application/json`, also with a charset), or `text/plain` with a body that starts with `{` or `[` (leading whitespace aside), which is what a browser sends for a `fetch()` with a JSON string and no `Content-Type` header. Other methods, such as `PUT` and `PATCH`, are not checked, nor are forms and file uploads.

The check runs right before the controller. A body that is read earlier is not covered, for example by Symfony's `json_login`: limit such routes in the web server.

### Error Messages

When a request exceeds the allowed size, an HTTP 413 response is automatically returned with the message "JSON payload too large" along with details about the received size and maximum allowed size.

### Migrating from the `IWF` Namespace

Since 1.2 the bundle lives in the `IWFWeb\JsonRequestCheckBundle` namespace. The old `IWF\JsonRequestCheckBundle` names keep working until 2.0, so updating needs no change in your app, with two exceptions:

- A compiler pass that calls `getDefinition()`, `hasDefinition()` or `removeDefinition()` with an old service ID has to use the new ID. The last two do not report an error.
- Code that compares class names as text, such as `$e::class === PayloadTooLargeException::class`, no longer matches the old name. Use `instanceof` or `is_a()`.

The old names are deprecated, so before 2.0:

- In `config/bundles.php`, replace `IWF\JsonRequestCheckBundle\IWFJsonRequestCheckBundle` with `IWFWeb\JsonRequestCheckBundle\IWFWebJsonRequestCheckBundle`. That also changes the bundle's name: paths such as `@IWFJsonRequestCheckBundle/...` then start with `@IWFWebJsonRequestCheckBundle/`.
- Everywhere else, replace `IWF\JsonRequestCheckBundle` with `IWFWeb\JsonRequestCheckBundle`.

The old bundle class, the old attributes and the old service IDs trigger a deprecation when they are used, which Symfony's profiler and logs show. The other old class names trigger none, because `catch`, `instanceof` and type declarations never load a class, so search your code for `IWF\JsonRequestCheckBundle`.

IDEs that index `vendor/`, such as PhpStorm, mark the old names as deprecated.

## Local Development Setup

### Installing Development Tools

Dev tools (php-cs-fixer, phpstan) are Composer-managed in `tools/`:

```bash
composer install
composer install --working-dir=tools
```

### Running Code Quality Checks

#### PHP-CS-Fixer (Code Style)

Check code style violations:
```bash
tools/vendor/bin/php-cs-fixer fix --dry-run --diff
```

Fix code style violations automatically:
```bash
tools/vendor/bin/php-cs-fixer fix
```

#### PHPStan (Static Analysis)

Run PHPStan analysis:
```bash
tools/vendor/bin/phpstan analyse
```

### Running the Tests

The tests boot the bundle in a small Symfony test kernel and send real requests through it:

```bash
vendor/bin/phpunit
```

### Development Workflow

Before committing your changes, ensure all checks pass:

```bash
# Run the tests
vendor/bin/phpunit

# Check code style
tools/vendor/bin/php-cs-fixer fix --dry-run --diff

# Run static analysis
tools/vendor/bin/phpstan analyse

# If everything passes, fix code style
tools/vendor/bin/php-cs-fixer fix
```

## Built With

- [PHP](https://www.php.net/) - Programming Language
- [Composer](https://getcomposer.org/) - Dependency Management
- [Symfony](https://symfony.com/) - The PHP framework used

## Contributing

Please read [CONTRIBUTING.md][contributing] for details on our code of conduct and the process for submitting pull requests.

This project uses [Conventional Commits](https://www.conventionalcommits.org/) for automated releases and changelog generation.

## Versioning

We use [SemVer](http://semver.org/) for versioning. For available versions, see the [tags on this repository][gh-tags].

## Authors

### Special thanks for all the people who had helped this project so far

- **Manuele** - [D3strukt0r](https://github.com/D3strukt0r)
- **Nick Steinwand** - [steinwandnick](https://github.com/steinwandnick)
- **Roland Brand** - [bar9](https://github.com/bar9)

See also the full list of [contributors][gh-contributors] who participated in this project.

### I would like to join this list. How can I help the project?

We're currently looking for contributions for the following:

- [ ] Bug fixes
- [ ] Translations
- [ ] etc...

For more information, please refer to our [CONTRIBUTING.md][contributing] guide.

## License

This project is licensed under the MIT License - see the [LICENSE.txt](LICENSE.txt) file for details.

## Acknowledgments

This project currently uses no third-party libraries or copied code.

[packagist]: https://packagist.org/packages/iwf-web/json-request-check-bundle
[gh-tags]: https://github.com/iwf-web/json-request-check-bundle/tags
[gh-contributors]: https://github.com/iwf-web/json-request-check-bundle/contributors
[contributing]: https://github.com/iwf-web/.github/blob/main/CONTRIBUTING.md
[code-of-conduct]: https://github.com/iwf-web/.github/blob/main/CODE_OF_CONDUCT.md
