<?php
/*
 * This file is part of the IWFJsonRequestCheckBundle package.
 *
 * (c) IWF AG / IWF Web Solutions <info@iwf.ch>
 * Author: Nick Steinwand <n.steinwand@iwf.ch>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

/**
 * JSON Request Check Bundle
 *
 * @package   JsonRequestCheckBundle
 * @author    IWF Web Solutions <web-solutions@iwf.ch>
 * @copyright Copyright (c) 2024-2026 IWF Web Solutions <web-solutions@iwf.ch>
 * @license   https://github.com/iwf-web/json-request-check-bundle/blob/main/LICENSE.txt MIT License
 * @link      https://github.com/iwf-web/json-request-check-bundle
 */

namespace IWFWeb\JsonRequestCheckBundle\EventSubscriber;

use IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckersChain;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\KernelEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;

readonly class JsonRequestCheckSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private JsonRequestCheckersChain $checkersChain,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            // TODO: Check on kernel.request in v2.0, before the firewall: json_login reads the body there
            KernelEvents::CONTROLLER => 'checkEvent',
        ];
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function checkEvent(KernelEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $this->checkersChain->checkEvent($event);
    }
}
