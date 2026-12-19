<?php

namespace Wexample\SymfonyRemotePdfFactory\Exception;

use Throwable;
use Wexample\PhpRemote\Exception\RemoteException;
use Wexample\SymfonyRemotePdfFactory\Service\PdfFactoryClient;

/**
 * The service could not render: out of reach, or refusing the document.
 */
class PdfFactoryException extends RemoteException
{
    public function __construct(
        string $message,
        ?Throwable $previous = null,
    ) {
        parent::__construct(PdfFactoryClient::KEY, $message, $previous);
    }
}
