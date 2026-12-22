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

// The deprecated IWF\JsonRequestCheckBundle names, loaded through Composer's "files" so they also work with an
// authoritative class map. catch, instanceof and type declarations compare these names without loading a class, so
// they have to exist up front, with no moment to trigger a deprecation; deprecated-names.php marks them for IDEs.
foreach ($legacyNames as $name) {
    class_alias('IWFWeb\JsonRequestCheckBundle\\'.$name, 'IWF\JsonRequestCheckBundle\\'.$name);
}

unset($legacyNames, $name);

// The bundle class and the attributes are always loaded where they are used, so they come with a deprecation.
spl_autoload_register(static function (string $class): void {
    $prefix = 'IWF\JsonRequestCheckBundle\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $file = __DIR__.'/'.str_replace('\\', '/', substr($class, strlen($prefix))).'.php';

    if (is_file($file)) {
        require $file;
    }
});
