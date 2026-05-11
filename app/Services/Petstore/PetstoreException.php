<?php

namespace App\Services\Petstore;

use RuntimeException;
use Throwable;

class PetstoreException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?int $status = null,
        public readonly ?array $context = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $status ?? 0, $previous);
    }

    public function isNotFound(): bool
    {
        return $this->status === 404;
    }

    public function isValidation(): bool
    {
        return in_array($this->status, [400, 405, 422], true);
    }
}
