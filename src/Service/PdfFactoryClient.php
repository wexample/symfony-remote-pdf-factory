<?php

namespace Wexample\SymfonyRemotePdfFactory\Service;

use RuntimeException;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Throwable;
use Wexample\PhpApi\Common\ClientOptions;
use Wexample\PhpRemote\Class\RemoteStatus;
use Wexample\SymfonyRemote\Class\AbstractHttpRemote;
use Wexample\SymfonyRemotePdfFactory\Class\PdfAttachment;
use Wexample\SymfonyRemotePdfFactory\Class\PdfOutput;
use Wexample\SymfonyRemotePdfFactory\Class\PdfTheme;
use Wexample\SymfonyRemotePdfFactory\Exception\PdfFactoryException;

/**
 * Posts a document and its charter to a pdf-factory service (POST /render) and gets
 * the PDF back. Its health (GET /health) is checked as a remote.
 *
 * A service out of reach, or refusing the document, raises a PdfFactoryException;
 * asked without its URL, a RemoteNotConfiguredException.
 */
class PdfFactoryClient extends AbstractHttpRemote
{
    public const string KEY = 'pdf_factory';

    public function __construct(
        HttpClientInterface $httpClient,
        private readonly ?string $baseUrl = null,
        ClientOptions $options = new ClientOptions(),
    ) {
        parent::__construct($httpClient, $options);
    }

    public function getKey(): string
    {
        return self::KEY;
    }

    public function getLabel(): string
    {
        return 'PDF factory';
    }

    protected function probe(): RemoteStatus
    {
        return $this->checkHealth($this->url('/health'));
    }

    protected function getUnconfiguredReason(): ?string
    {
        return '' === (string) $this->baseUrl ? 'No pdf-factory URL (wexample_symfony_remote_pdf_factory.url).' : null;
    }

    protected function createException(
        string $message,
        ?Throwable $previous = null
    ): RuntimeException {
        return new PdfFactoryException($message, $previous);
    }

    /**
     * @param array               $document    A `doc` node.
     * @param list<PdfAttachment> $attachments Files embedded in the PDF; the document then needs its `created` date.
     * @return string The PDF bytes.
     */
    public function render(
        array $document,
        ?PdfTheme $theme = null,
        array $attachments = [],
        ?PdfOutput $output = null
    ): string {
        $this->assertConfigured();

        $payload = ['document' => $document];
        if ($theme && $themeData = $theme->toArray()) {
            $payload['theme'] = $themeData;
        }
        if ($attachments) {
            $payload['attachments'] = array_map(fn (PdfAttachment $attachment) => $attachment->toArray(), $attachments);
        }
        if ($output && $outputData = $output->toArray()) {
            $payload['output'] = $outputData;
        }

        return $this->request('POST', $this->url('/render'), ['json' => $payload], static function (ResponseInterface $response): string {
            if (200 !== $response->getStatusCode()) {
                throw new PdfFactoryException('pdf-factory refused the document: '.$response->getContent(false));
            }

            return $response->getContent();
        });
    }

    private function url(string $path): string
    {
        return rtrim((string) $this->baseUrl, '/').$path;
    }
}
