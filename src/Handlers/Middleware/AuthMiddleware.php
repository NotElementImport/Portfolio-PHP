<?php

namespace App\Handlers\Middleware;

use App\Handlers\Response\ApiResponse;
use App\Services\AuthService;
use App\Services\CredentialService;
use DomainException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as Handler;

final class AuthMiddleware implements MiddlewareInterface
{
    public function __construct(
        private AuthService       $auth,
        private CredentialService $credential,
    ) {}

    public function process(Request $request, Handler $handler): Response
    {
        try {
            $header = $request->getHeaderLine('Authorization');

            if (!str_starts_with($header, 'Bearer '))
                throw new DomainException("Missing token");

            $token = substr($header, 7);

            $this->credential->SetCredential(
                $this->auth->readTokenOrFail($token)
            );
        } catch (\Throwable $e) {
            return ApiResponse::fromException($e);
        }

        return $handler->handle($request);
    }
}
