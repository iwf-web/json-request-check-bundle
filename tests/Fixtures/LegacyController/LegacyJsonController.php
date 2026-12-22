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

namespace IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\LegacyController;

use IWF\JsonRequestCheckBundle\Attribute\JsonRequestCheck;
use IWF\JsonRequestCheckBundle\Check\JsonRequestCheckerInterface;
use IWF\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider;
use Symfony\Component\HttpFoundation\JsonResponse;

final class LegacyJsonController
{
    #[JsonRequestCheck(maxJsonContentSize: 100)]
    public function limited(): JsonResponse
    {
        return new JsonResponse(['ok' => true]);
    }

    public function checker(JsonRequestCheckerInterface $checker): JsonResponse
    {
        return new JsonResponse(['checker' => $checker::class]);
    }

    public function provider(MaxContentLengthValueProvider $provider): JsonResponse
    {
        return new JsonResponse(['limit' => $provider->getMaxContentLengthValue(self::class.'::limited')]);
    }
}
