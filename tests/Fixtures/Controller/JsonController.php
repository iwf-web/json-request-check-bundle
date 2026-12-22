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

namespace IWFWeb\JsonRequestCheckBundle\Tests\Fixtures\Controller;

use IWFWeb\JsonRequestCheckBundle\Attribute\JsonRequestCheck;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class JsonController
{
    #[Route('/limited', methods: ['POST'])]
    #[JsonRequestCheck(maxJsonContentSize: 100)]
    public function limited(): JsonResponse
    {
        return new JsonResponse(['ok' => true]);
    }

    #[Route('/default', methods: ['POST', 'PUT', 'PATCH'])]
    public function default(): JsonResponse
    {
        return new JsonResponse(['ok' => true]);
    }
}
