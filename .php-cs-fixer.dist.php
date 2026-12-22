<?php declare(strict_types=1);

require_once __DIR__.'/tools/vendor/autoload.php';

use IWFWeb\CodingStandard\IWFWebStandardRiskySet;
use IWFWeb\CodingStandard\IWFWebStandardSet;
use PhpCsFixer\Config;
use PhpCsFixer\Finder;

// The years and the holder come from LICENSE.txt, so a new year changes nothing until the license does.
preg_match(
    '/Copyright \(c\) ([0-9][0-9,\s-]*[0-9])\s+(.+)/',
    (string) file_get_contents(__DIR__.'/LICENSE.txt'),
    $copyright,
);
[, $years, $name] = $copyright;

$header = <<<EOF
    JSON Request Check Bundle

    @package   JsonRequestCheckBundle
    @author    {$name} <web-solutions@iwf.ch>
    @copyright Copyright (c) {$years} {$name} <web-solutions@iwf.ch>
    @license   https://github.com/iwf-web/json-request-check-bundle/blob/main/LICENSE.txt MIT License
    @link      https://github.com/iwf-web/json-request-check-bundle
    EOF;

// https://github.com/FriendsOfPHP/PHP-CS-Fixer/blob/master/doc/ruleSets/index.rst
// https://github.com/FriendsOfPHP/PHP-CS-Fixer/blob/master/doc/rules/index.rst
return (new Config())
    ->registerCustomRuleSets([
        new IWFWebStandardSet(),
        new IWFWebStandardRiskySet(),
    ])
    ->setFinder(Finder::create()
        ->in(__DIR__)
        ->ignoreDotFiles(false)
        ->ignoreVCSIgnored(true),
    )
    ->setRiskyAllowed(true)
    ->setUnsupportedPhpVersionAllowed(true)
    ->setRules([
        '@IWFWeb/standard' => true,
        '@IWFWeb/standard:risky' => true,

        // Put license in all file headers
        'header_comment' => [
            'comment_type' => 'PHPDoc',
            'header' => $header,
        ],
    ])
;

// @php-cs-fixer-ignore header_comment
