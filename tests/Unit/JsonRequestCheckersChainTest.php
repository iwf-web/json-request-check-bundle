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

use IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckerInterface;
use IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckersChain;
use IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckResult;
use IWFWeb\JsonRequestCheckBundle\Exception\JsonRequestValidationException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;

/**
 * @internal
 */
final class JsonRequestCheckersChainTest extends TestCase
{
    public function testInvalidResultWithoutMessageIsRejectedWithBadRequest(): void
    {
        $chain = new JsonRequestCheckersChain();
        $chain->addChecker(new class implements JsonRequestCheckerInterface {
            public function check(Request $request): JsonRequestCheckResult
            {
                return JsonRequestCheckResult::createInvalid();
            }

            public function supports(Request $request): bool
            {
                return true;
            }
        });

        $event = new RequestEvent(
            self::createStub(HttpKernelInterface::class),
            Request::create('/', 'POST'),
            HttpKernelInterface::MAIN_REQUEST,
        );

        try {
            $chain->checkEvent($event);
            self::fail('The chain accepted an invalid result.');
        } catch (JsonRequestValidationException $e) {
            self::assertSame(400, $e->getStatusCode());
            self::assertSame('Invalid JSON request', $e->getMessage());
        }
    }
}
