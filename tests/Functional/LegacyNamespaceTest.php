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

namespace IWFWeb\JsonRequestCheckBundle\Tests\Functional;

use IWF\JsonRequestCheckBundle\Attribute\JsonRequestCheck as LegacyJsonRequestCheck;
use IWFWeb\JsonRequestCheckBundle\Check\Checks\MaxContentLengthChecker;
use IWFWeb\JsonRequestCheckBundle\DependencyInjection\Configuration;
use IWFWeb\JsonRequestCheckBundle\Exception\ContentLengthMismatchException;
use IWFWeb\JsonRequestCheckBundle\Exception\PayloadTooLargeException;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Component\HttpFoundation\Response;

/**
 * The names from before the move to the IWFWeb namespace keep working, each with a deprecation.
 *
 * Every test runs in its own process: PHP loads a class, and with it its deprecation, only once per process.
 *
 * @internal
 */
#[RunTestsInSeparateProcesses]
final class LegacyNamespaceTest extends KernelTestCase
{
    public function testOldBundleClassStillEnforcesTheLimits(): void
    {
        $deprecations = self::deprecationsDuring(static function (): void {
            self::assertSame(413, self::statusCode(
                '/limited',
                self::jsonOfSize(101),
                bundleClass: 'IWF\JsonRequestCheckBundle\IWFJsonRequestCheckBundle',
            ));
        });

        self::assertContains(
            'Since iwf-web/json-request-check-bundle 1.2: The "IWF\JsonRequestCheckBundle\IWFJsonRequestCheckBundle" class is deprecated, use "IWFWeb\JsonRequestCheckBundle\IWFWebJsonRequestCheckBundle" instead.',
            $deprecations,
        );
    }

    public function testOldAttributeStillLimitsItsRoute(): void
    {
        $deprecations = self::deprecationsDuring(static function (): void {
            self::assertSame(200, self::statusCode('/legacy-limited', self::jsonOfSize(100), withLegacyController: true));
            self::assertSame(413, self::statusCode('/legacy-limited', self::jsonOfSize(101), withLegacyController: true));
        });

        self::assertContains(
            'Since iwf-web/json-request-check-bundle 1.2: The "IWF\JsonRequestCheckBundle\Attribute\JsonRequestCheck" attribute is deprecated, use "IWFWeb\JsonRequestCheckBundle\Attribute\JsonRequestCheck" instead.',
            $deprecations,
        );
    }

    public function testOldAttributeKeepsItsGetterAndItsCheck(): void
    {
        self::deprecationsDuring(static function (): void {
            self::assertSame(100, (new LegacyJsonRequestCheck(100))->getMaxJsonContentSize());

            try {
                new LegacyJsonRequestCheck(0);
                self::fail('A limit of 0 was accepted.');
            } catch (\InvalidArgumentException $e) {
                self::assertSame('Maximum JSON content size must be a positive integer', $e->getMessage());
            }
        });
    }

    /**
     * @param array<string, mixed> $expected
     */
    #[TestWith(['/legacy-provider', ['limit' => 100]], 'class')]
    #[TestWith(['/legacy-checker', ['checker' => MaxContentLengthChecker::class]], 'interface')]
    public function testServiceIsStillInjectedByItsOldName(string $path, array $expected): void
    {
        $response = null;
        self::deprecationsDuring(static function () use ($path, &$response): void {
            $response = self::send($path, '', method: 'GET', withLegacyController: true);
        });

        self::assertInstanceOf(Response::class, $response);
        self::assertSame($expected, json_decode((string) $response->getContent(), true));
    }

    public function testOldDependencyInjectionClassesStillExist(): void
    {
        $deprecations = self::deprecationsDuring(static function (): void {
            self::assertTrue(is_a('IWF\JsonRequestCheckBundle\DependencyInjection\Configuration', Configuration::class, true)); // @phpstan-ignore function.alreadyNarrowedType
        });

        self::assertCount(1, $deprecations);
    }

    /**
     * With opcache preloading the old names already exist when Composer loads the file.
     */
    public function testOldNamesCanBeLoadedAgainWithoutWarning(): void
    {
        $warnings = [];
        set_error_handler(static function (int $level, string $message) use (&$warnings): bool {
            $warnings[] = $message;

            return true;
        });

        try {
            require \dirname(__DIR__, 2).'/legacy/autoload.php';
        } finally {
            restore_error_handler();
        }

        self::assertSame([], $warnings);
    }

    /**
     * A catch compares by name without loading the class, so this only works if the old name already exists.
     */
    public function testOldExceptionNameStillCatchesTheThrownException(): void
    {
        $caught = null;

        try {
            throw new PayloadTooLargeException();
        } catch (\IWF\JsonRequestCheckBundle\Exception\PayloadTooLargeException $e) {
            $caught = $e;
        }

        // PHPStan loads the aliases itself, so it already knows what these assertions check at runtime.
        self::assertInstanceOf(PayloadTooLargeException::class, $caught); // @phpstan-ignore staticMethod.alreadyNarrowedType
        self::assertTrue(is_subclass_of(ContentLengthMismatchException::class, 'IWF\JsonRequestCheckBundle\Exception\JsonRequestValidationException')); // @phpstan-ignore function.alreadyNarrowedType, staticMethod.alreadyNarrowedType
    }

    public function testOldCheckerInterfaceStillMatchesTheCheckers(): void
    {
        // PHPStan loads the aliases itself, so it already knows what this assertion checks at runtime.
        self::assertTrue(is_subclass_of(MaxContentLengthChecker::class, 'IWF\JsonRequestCheckBundle\Check\JsonRequestCheckerInterface')); // @phpstan-ignore function.alreadyNarrowedType, staticMethod.alreadyNarrowedType
    }

    /**
     * Symfony triggers deprecations silenced, so PHPUnit would not report them: collect them directly.
     *
     * @return list<string>
     */
    private static function deprecationsDuring(callable $callback): array
    {
        $deprecations = [];
        set_error_handler(static function (int $level, string $message) use (&$deprecations): bool {
            if ($level !== E_USER_DEPRECATED) {
                return false;
            }

            if (str_starts_with($message, 'Since iwf-web/json-request-check-bundle')) {
                $deprecations[] = $message;
            }

            return true;
        });

        try {
            $callback();
        } finally {
            restore_error_handler();
        }

        return $deprecations;
    }
}
