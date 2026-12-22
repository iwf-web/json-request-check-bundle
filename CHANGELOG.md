# Changelog

## [1.2.0](https://github.com/iwf-web/json-request-check-bundle/compare/v1.1.0...1.2.0) (2026-12-22)


### ✨ Features

* move the namespace to IWFWeb, keep the IWF namespace working ([2f3c3f4](https://github.com/iwf-web/json-request-check-bundle/commit/2f3c3f432ddd80e5174fdb9c80cc054d2633017b))


### 🐛 Bug Fixes

* answer a content length mismatch with 400 instead of a type error ([57ca627](https://github.com/iwf-web/json-request-check-bundle/commit/57ca6272cddd1969b0fb9e376e02d699179717d1))
* close the gaps in the json size limit ([a4dc027](https://github.com/iwf-web/json-request-check-bundle/commit/a4dc027d1bc7ac9ea6596cb8761617b52d4deec2))
* close the last gaps when updating from 1.1 ([4c3b9f5](https://github.com/iwf-web/json-request-check-bundle/commit/4c3b9f55558c2d9d490b42918321d09eaa2e0803))
* ignore the attribute on a class, as in 1.1 ([7816228](https://github.com/iwf-web/json-request-check-bundle/commit/7816228ac338665474f263a2eb55f3ff9524f8ce))
* keep apps on 1.1 working with preloading and old service ids ([6c4aa8a](https://github.com/iwf-web/json-request-check-bundle/commit/6c4aa8a3f47cd8346618b2b556b621dabb8b3b73))
* keep the old IWF namespace working through deprecated classes ([216c467](https://github.com/iwf-web/json-request-check-bundle/commit/216c467eb0419ae00f069acf53dc44d853ad3174))
* let apps on 1.1 update without any changes ([afa560e](https://github.com/iwf-web/json-request-check-bundle/commit/afa560e98bab084e56528c860698330df0d0bda4))
* let symfony flex find the bundle and keep the 1.1 api working ([88b0160](https://github.com/iwf-web/json-request-check-bundle/commit/88b01609482c650b3ada08a474a6772ccdf79512))
* read the declared content length from the request headers ([544688e](https://github.com/iwf-web/json-request-check-bundle/commit/544688e2404ba0ed409050702bab9f0801da29fd))
* require symfony 6.2, the oldest version that works ([c17efdd](https://github.com/iwf-web/json-request-check-bundle/commit/c17efdd71451e2021e4768afa969a8748b4b9d3f))
* require symfony/yaml, which loads the bundle's service definitions ([d9262e2](https://github.com/iwf-web/json-request-check-bundle/commit/d9262e2f9b589e1f486327cfe23e22c101525bcc))
* resolve the phpstan baseline ([c1026e7](https://github.com/iwf-web/json-request-check-bundle/commit/c1026e75df8071291362cd45341591be77f559a7))
* tell uploads from json and apply every route limit ([76459cd](https://github.com/iwf-web/json-request-check-bundle/commit/76459cdef32828b168396ca78999fad8cbce3919))


### ♻️ Refactoring

* remove the namespace shim that broke the container ([1433fc9](https://github.com/iwf-web/json-request-check-bundle/commit/1433fc93792020934f9a09cee97b28fc6139f4d9))


### 📚 Documentation

* add agent guidance ([3435e91](https://github.com/iwf-web/json-request-check-bundle/commit/3435e91bd9db20e9a1874a2bc3149044a04b9caf))
* mark the plans for 2.0 in the code ([f5d0d58](https://github.com/iwf-web/json-request-check-bundle/commit/f5d0d581a5a1055348da3bfb365be2a416e00218))
* rewrite the readme ([5fbf065](https://github.com/iwf-web/json-request-check-bundle/commit/5fbf065ff9bf8cf32ee196590ec9e7272c89db5e))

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
