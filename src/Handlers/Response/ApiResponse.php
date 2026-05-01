<?php

namespace App\Handlers\Response;

use Slim\Psr7\Response as SlimResponse;

/**
 * JSON HTTP response for API handlers.
 *
 * Extends Slim's PSR-7 Response with automatic JSON serialization
 * and exception-to-status mapping.
 *
 * Usage:
 *   new ApiResponse($data, 200)
 *   ApiResponse::message('Created', 201)
 *   ApiResponse::fromException($e)
 *
 * Exception → HTTP status mapping:
 *   InvalidArgumentException → 400
 *   DomainException          → 422
 *   any other Throwable      → 500 (includes file, code, trace)
 */
final class ApiResponse extends SlimResponse
{
    /**
     * Creates a response with a plain message body.
     */
    public static function message(string $body, int $status): self
    {
        return new self(['message' => $body], $status);
    }

    /**
     * Creates a response from an exception, mapping its type to an HTTP status code.
     * For unhandled exceptions (500), includes file, code and trace in the body.
     */
    public static function fromException(\Throwable $e): self
    {
        $body = ['message' => $e->getMessage()];

        return match (true) {
            $e instanceof \InvalidArgumentException => new self($body, 400),
            $e instanceof \DomainException          => new self($body, 422),
            default => new self(array_merge($body, [
                'file'  => $e->getFile(),
                'code'  => $e->getCode(),
                'trace' => $e->getTrace(),
            ]), 500),
        };
    }

    /**
     * Builds the response: sets Content-Type to application/json and writes the serialized body.
     *
     * @param mixed $body   Any value supported by {@see serialize()}: array, object with toArray(),
     *                      JsonSerializable, or scalar
     * @param int   $status HTTP status code
     */
    public function __construct(mixed $body, int $status = 200)
    {
        parent::__construct($status);

        $this->headers->addHeader('Content-Type', 'application/json');
        $this->getBody()->write(
            json_encode(self::serialize($body), JSON_UNESCAPED_UNICODE)
        );
    }

    /**
     * Converts a value to a JSON-encodable structure.
     * Resolution order: array → toArray() → JsonSerializable → scalar as-is.
     */
    private static function serialize(mixed $result): mixed
    {
        if (is_array($result))
            return $result;
        elseif (method_exists($result, 'toArray'))
            return $result->toArray();
        elseif($result instanceof \JsonSerializable)
            return $result->jsonSerialize();

        return $result;
    }
}
