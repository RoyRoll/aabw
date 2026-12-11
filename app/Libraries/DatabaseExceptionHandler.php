<?php

namespace App\Libraries;

use CodeIgniter\Debug\ExceptionHandlerInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class DatabaseExceptionHandler implements ExceptionHandlerInterface
{
    public function handle(
        Throwable $exception,
        RequestInterface $request,
        ResponseInterface $response,
        int $statusCode,
        int $exitCode,
    ): void {
        log_message('critical', 'Database connection/query error: {message}', [
            'message' => $exception->getMessage(),
        ]);

        if ($request instanceof IncomingRequest) {
            $status = 503;
            $response->setStatusCode($status, 'Service Unavailable');

            if (! headers_sent()) {
                header(
                    sprintf(
                        'HTTP/%s %s %s',
                        $request->getProtocolVersion(),
                        $status,
                        'Service Unavailable',
                    ),
                    true,
                    $status,
                );
            }

            if (! str_contains($request->getHeaderLine('accept'), 'text/html')) {
                $response->setJSON([
                    'status'  => $status,
                    'message' => 'Database service is temporarily unavailable. Please try again later.',
                ])->send();
            } else {
                include APPPATH . 'Views/errors/html/database_unavailable.php';
            }
        } else {
            fwrite(STDERR, "Database unavailable: " . $exception->getMessage() . PHP_EOL);
        }

        if (ENVIRONMENT !== 'testing') {
            exit($exitCode);
        }
    }
}
