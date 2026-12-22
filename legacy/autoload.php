<?php declare(strict_types=1);

/**
 * JSON Request Check Bundle
 *
 * @package   JsonRequestCheckBundle
 * @author    IWF Web Solutions <web-solutions@iwf.ch>
 * @copyright Copyright (c) 2024-2026 IWF Web Solutions <web-solutions@iwf.ch>
 * @license   https://github.com/iwf-web/json-request-check-bundle/blob/main/LICENSE.txt MIT License
 * @link      https://github.com/iwf-web/json-request-check-bundle
 */

$legacyNames = [
    'Check\Checks\MaxContentLengthChecker',
    'Check\JsonRequestCheckerInterface',
    'Check\JsonRequestCheckersChain',
    'Check\JsonRequestCheckResult',
    'EventSubscriber\JsonRequestCheckSubscriber',
    'EventSubscriber\JsonRequestValidationExceptionSubscriber',
    'Exception\ContentLengthMismatchException',
    'Exception\JsonRequestValidationException',
    'Exception\PayloadTooLargeException',
    'Provider\MaxContentLengthValueProvider',
];

// TODO: Remove the legacy folder in v2.0, with its entries in composer.json, phpstan.dist.neon and .gitattributes
// The deprecated IWF\JsonRequestCheckBundle names, loaded through Composer's "files" so they also work with an
// authoritative class map. catch, instanceof and type declarations compare these names without loading a class, so
// they have to exist up front, with no moment to trigger a deprecation; deprecated-names.php marks them for IDEs.
foreach ($legacyNames as $name) {
    $legacyName = 'IWF\JsonRequestCheckBundle\\'.$name;

    // With opcache preloading the aliases outlive the request, while this file runs in every one.
    if (!class_exists($legacyName, false) && !interface_exists($legacyName, false)) {
        class_alias('IWFWeb\JsonRequestCheckBundle\\'.$name, $legacyName);
    }
}

unset($legacyNames, $legacyName, $name);

// The bundle class, the attributes and the DependencyInjection classes are always loaded where they are used, so they
// come with a deprecation.
spl_autoload_register(static function (string $class): void {
    $prefix = 'IWF\JsonRequestCheckBundle\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $file = __DIR__.'/'.str_replace('\\', '/', substr($class, strlen($prefix))).'.php';

    if (is_file($file)) {
        require $file;

        return;
    }

    $currentClass = 'IWFWeb\JsonRequestCheckBundle\\'.substr($class, strlen($prefix));

    if (str_starts_with($class, $prefix.'DependencyInjection\\') && class_exists($currentClass)) {
        trigger_deprecation(
            'iwf-web/json-request-check-bundle',
            '1.2',
            'The "%s" class is deprecated, use "%s" instead.',
            $class,
            $currentClass,
        );

        class_alias($currentClass, $class);
    }
});
