<?php

/**
 * JSON Request Check Bundle
 *
 * @package   JsonRequestCheckBundle
 * @author    IWF Web Solutions <web-solutions@iwf.ch>
 * @copyright Copyright (c) 2024-2026 IWF Web Solutions <web-solutions@iwf.ch>
 * @license   https://github.com/iwf-web/json-request-check-bundle/blob/main/LICENSE.txt MIT License
 * @link      https://github.com/iwf-web/json-request-check-bundle
 */

namespace App\Controller\Api;

use IWFWeb\JsonRequestCheckBundle\Attribute\JsonRequestCheck;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Example API controller demonstrating the JsonRequestCheck attribute.
 */
class ApiController extends AbstractController
{
    /**
     * Example endpoint that limits the maximum JSON payload size.
     *
     * This endpoint will automatically reject any JSON payload larger than 5KB.
     */
    #[Route(
        path: '/api/data',
        name: 'api_data',
        requirements: ['_format' => 'json'],
        defaults: ['_format' => 'json'],
        methods: [Request::METHOD_POST],
    )]
    #[JsonRequestCheck(maxJsonContentSize: 5120)] // Limited to 5KB
    public function __invoke(Request $request): JsonResponse
    {
        // A request sent as JSON has been checked for its size here, one with another content type has not
        $jsonData = json_decode($request->getContent(), true);

        return $this->json([
            'status' => 'success',
            'contentSize' => $request->server->get('HTTP_CONTENT_LENGTH'),
            ...$jsonData,
        ]);
    }
}
