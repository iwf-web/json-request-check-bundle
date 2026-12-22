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

namespace IWFWeb\JsonRequestCheckBundle\Tests\Unit;

use IWFWeb\JsonRequestCheckBundle\Check\Checks\MaxContentLengthChecker;
use IWFWeb\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

/**
 * @internal
 */
final class MaxContentLengthCheckerTest extends TestCase
{
    #[DataProvider('provideLimitIsFoundForControllerCases')]
    public function testLimitIsFoundForController(mixed $controller): void
    {
        $checker = new MaxContentLengthChecker(new MaxContentLengthValueProvider([self::class.'::save' => 5, self::class.'::__invoke' => 5], 1000));
        $request = Request::create('/', 'POST', server: ['CONTENT_TYPE' => 'application/json', 'CONTENT_LENGTH' => '10'], content: '{"a":1234}');
        $request->attributes->set('_controller', $controller);

        self::assertFalse($checker->check($request)->isValid());
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function provideLimitIsFoundForControllerCases(): iterable
    {
        yield 'string' => [self::class.'::save'];

        yield 'invokable class name' => [self::class];

        yield 'class and method' => [[self::class, 'save']];

        yield 'object and method' => [[new self('save'), 'save']];

        yield 'invokable object' => [new self('__invoke')];
    }
}
