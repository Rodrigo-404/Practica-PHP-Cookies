<?php
namespace exceptions;

use JetBrains\PhpStorm\Pure;
use Throwable;

class EmptyCampException extends \Exception
{
    private array $camps;
    #[Pure]
    public function __construct(string $message = "", array $camps = [], int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->camps = $camps;
    }

    public function getCamps(): array
    {
        return $this->camps;
    }
}