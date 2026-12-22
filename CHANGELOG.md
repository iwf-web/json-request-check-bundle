# Changelog

## [1.1.0](https://github.com/iwf-web/json-request-check-bundle/compare/v1.0.0...v1.1.0) (2025-06-19)


### ✨ Features

* Refactor to an expandable checker architecture (PR #2: refactor-to-expandable). ([2b7d549](https://github.com/iwf-web/json-request-check-bundle/commit/2b7d54955a963f03585bd4c5209234ae74930c3e))
* Introduce JsonRequestCheckerInterface + JsonRequestCheckersChain
  (chain-of-responsibility for pluggable checks)
* Extract MaxContentLengthChecker as first chain member
* New JsonRequestCheckersPass compiler pass to register checkers by tag;
  rename JsonRequestCheckPass -> MaxContentLengthValuePass
* Rename JsonRequestCheckMaxContentLengthValueProvider
  -> MaxContentLengthValueProvider
* New JsonRequestCheckResult value object; checkers can throw or return result
* New ContentLengthMismatchException and JsonRequestValidationException base;
  rename PayloadTooLargeExceptionSubscriber
  -> JsonRequestValidationExceptionSubscriber
* Add #[JsonRequestChecker] attribute for tagging custom checkers
* Add 4 KB example payload + README update

## [1.0.0](https://github.com/iwf-web/json-request-check-bundle/commits/v1.0.0) (2025-02-25)


### ✨ Features

* Initial release of the iwf-web/json-request-check-bundle Symfony bundle. ([9b09b45](https://github.com/iwf-web/json-request-check-bundle/commit/9b09b45a395b1edddffcaaf651cd2c539fb02e19))
* Provides HashDos protection by limiting JSON request payload sizes.
* #[JsonRequestCheck(maxJsonContentSize: ...)] attribute for per-route limits
* Configurable default via iwf_json_request_check.default_max_content_length
* KernelEvents::CONTROLLER subscriber validates incoming JSON requests
* PayloadTooLargeException + dedicated exception subscriber
* Compiler pass wires max-content-length value provider
* README, LICENSE, example controller and config
