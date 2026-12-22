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

namespace IWF\JsonRequestCheckBundle\Check {
    // Never executed: these declarations only tell IDEs and static analysis that the old names are deprecated. The
    // names themselves are class_alias()es in autoload.php.
    if (false) {
        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckerInterface} instead */
        interface JsonRequestCheckerInterface extends \IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckerInterface {}

        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckersChain} instead */
        class JsonRequestCheckersChain extends \IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckersChain {}

        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckResult} instead */
        class JsonRequestCheckResult extends \IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckResult {}
    }
}

namespace IWF\JsonRequestCheckBundle\Exception {
    if (false) {
        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\Exception\ContentLengthMismatchException} instead */
        class ContentLengthMismatchException extends \IWFWeb\JsonRequestCheckBundle\Exception\ContentLengthMismatchException {}

        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\Exception\JsonRequestValidationException} instead */
        class JsonRequestValidationException extends \IWFWeb\JsonRequestCheckBundle\Exception\JsonRequestValidationException {}

        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\Exception\PayloadTooLargeException} instead */
        class PayloadTooLargeException extends \IWFWeb\JsonRequestCheckBundle\Exception\PayloadTooLargeException {}
    }
}

namespace IWF\JsonRequestCheckBundle\Check\Checks {
    if (false) {
        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\Check\Checks\MaxContentLengthChecker} instead */
        readonly class MaxContentLengthChecker extends \IWFWeb\JsonRequestCheckBundle\Check\Checks\MaxContentLengthChecker {}
    }
}

namespace IWF\JsonRequestCheckBundle\EventSubscriber {
    if (false) {
        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\EventSubscriber\JsonRequestCheckSubscriber} instead */
        readonly class JsonRequestCheckSubscriber extends \IWFWeb\JsonRequestCheckBundle\EventSubscriber\JsonRequestCheckSubscriber {}

        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\EventSubscriber\JsonRequestValidationExceptionSubscriber} instead */
        class JsonRequestValidationExceptionSubscriber extends \IWFWeb\JsonRequestCheckBundle\EventSubscriber\JsonRequestValidationExceptionSubscriber {}
    }
}

namespace IWF\JsonRequestCheckBundle\Provider {
    if (false) {
        /** @deprecated since 1.2, use {@see \IWFWeb\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider} instead */
        readonly class MaxContentLengthValueProvider extends \IWFWeb\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider {}
    }
}
