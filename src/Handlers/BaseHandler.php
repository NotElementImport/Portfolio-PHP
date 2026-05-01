<?php

namespace App\Handlers;

use App\Handlers\Response\ApiResponse;
use DomainException;
use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use RuntimeException;

/**
 * Base class for API handlers, inspired by Spring @RestController.
 *
 * Subclasses implement handle() with any mix of typed parameters.
 * All parameters (scalars and DTOs) are resolved from the same flat data pool
 * (body + query + path args) by parameter name.
 *
 * Example:
 *   public function handle(int $id, string $q, MessageDto $message): PostModel
 *
 * Exception → HTTP status mapping:
 *   InvalidArgumentException → 400
 *   DomainException          → 422
 *   RuntimeException         → 500
 */
abstract class BaseHandler
{
    protected Request $request;

    public function __invoke(Request $request, Response $response, array $args = []): Response
    {
        $this->request = $request;

        try {
            $data = array_merge(
                $this->normalizeHeaders($request->getHeaders()),
                (array) ($request->getParsedBody() ?? []),
                $request->getQueryParams(),
                $args,
            );

            $params = (new ReflectionMethod($this, 'handle'))->getParameters();
            $result = $this->handle(...$this->resolve($params, $data));

            if ($result === null)
                return $response->withStatus(204);
            return new ApiResponse($result, 200);

        } catch (\Throwable $e) {
            return ApiResponse::fromException($e);
        }
    }

    /**
     * Resolves a list of reflection parameters from a flat data pool.
     * Scalars are cast; class types are hydrated recursively from the same pool.
     *
     * @param  ReflectionParameter[]  $params
     * @param  array<string, mixed>   $data
     * @return array<mixed>
     */
    /**
     * Normalizes header names to snake_case for use as parameter names.
     * e.g. Authorization → authorization, Accept-Language → accept_language
     *
     * @param  array<string, string[]> $headers
     * @return array<string, string>
     */
    private function normalizeHeaders(array $headers): array
    {
        $result = [];
        foreach ($headers as $name => $values) {
            $key          = lcfirst(str_replace(' ', '', ucwords(strtolower(str_replace('-', ' ', $name)))));
            $result[$key] = implode(', ', $values);
        }
        return $result;
    }

    private function resolve(array $params, array $data): array
    {
        $args = [];

        foreach ($params as $param) {
            $name  = $param->getName();
            $type  = $param->getType();
            $value = $data[$name] ?? ($param->isDefaultValueAvailable() ? $param->getDefaultValue() : null);

            if ($type instanceof ReflectionNamedType) {
                if (!$type->isBuiltin()) {
                    $class    = $type->getName();
                    $ctorParams = (new \ReflectionClass($class))->getConstructor()?->getParameters() ?? [];
                    $value    = new $class(...$this->resolve($ctorParams, $data));
                } elseif ($value !== null) {
                    settype($value, $type->getName());
                }
            }

            $args[] = $value;
        }

        return $args;
    }
}
