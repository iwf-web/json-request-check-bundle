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

namespace IWFWeb\JsonRequestCheckBundle\Check\Checks;

use IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckerInterface;
use IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckResult;
use IWFWeb\JsonRequestCheckBundle\Exception\ContentLengthMismatchException;
use IWFWeb\JsonRequestCheckBundle\Exception\PayloadTooLargeException;
use IWFWeb\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider;
use Symfony\Component\HttpFoundation\Request;

readonly class MaxContentLengthChecker implements JsonRequestCheckerInterface
{
    public function __construct(
        private MaxContentLengthValueProvider $maxContentLengthValueProvider,
    ) {}

    public function check(Request $request): JsonRequestCheckResult
    {
        $declaredContentLength = (int) $request->headers->get('Content-Length');
        $controllerName = $this->getControllerName($request->attributes->get('_controller'));
        $maxContentLength = $this->maxContentLengthValueProvider->getMaxContentLengthValue($controllerName);
        $actualContentLength = \strlen($request->getContent());

        if ($actualContentLength !== $declaredContentLength) {
            return JsonRequestCheckResult::createInvalid(customExceptionClass: ContentLengthMismatchException::class);
        }

        if ($actualContentLength > $maxContentLength) {
            return JsonRequestCheckResult::createInvalid(
                null,
                [
                    'receivedLength' => $actualContentLength,
                    'allowedLength' => $maxContentLength,
                ],
                PayloadTooLargeException::class,
            );
        }

        return JsonRequestCheckResult::createValid();
    }

    public function supports(Request $request): bool
    {
        // TODO: Check PUT and PATCH as well in v2.0
        if ($request->getMethod() !== Request::METHOD_POST) {
            return false;
        }

        $declaredContentLength = (int) $request->headers->get('Content-Length');
        $actualContentLength = \strlen($request->getContent());

        if ($declaredContentLength === 0 && $actualContentLength === 0) {
            return false;
        }

        $format = $request->getContentTypeFormat();
        // Some supported Symfony versions, such as 6.4, only recognise media types written in lowercase.
        // Without the parameters: the random boundary of an upload can contain "json".
        $mediaType = strtolower(trim(explode(';', $request->headers->get('Content-Type', ''), 2)[0]));

        if ($format === 'txt' || $mediaType === 'text/plain') {
            return $this->contentLooksLikeJson($request->getContent());
        }

        // TODO: Check every body that looks like JSON in v2.0, except forms and multipart uploads
        return $format === 'json' || str_contains($mediaType, 'json');
    }

    /**
     * Returns the controller the way the limits are stored: "class or service ID::method".
     */
    private function getControllerName(mixed $controller): string
    {
        if (\is_array($controller) && isset($controller[0], $controller[1]) && \is_string($controller[1])) {
            $class = \is_object($controller[0]) ? $controller[0]::class : $controller[0];

            return \is_string($class) ? $class.'::'.$controller[1] : '';
        }

        if (\is_object($controller)) {
            return $controller::class;
        }

        return \is_string($controller) ? $controller : '';
    }

    private function contentLooksLikeJson(string $content): bool
    {
        $firstCharacter = $content[strspn($content, " \t\r\n")] ?? '';

        return $firstCharacter === '{' || $firstCharacter === '[';
    }
}
