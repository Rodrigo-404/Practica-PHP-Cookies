<?php

namespace exceptions;

use JetBrains\PhpStorm\Pure;
use Throwable;

class UserNotExistsException extends \Exception
{
    private string $userName;

    #[Pure]
    public function __construct(string $message = "", string $userName = "", int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->userName = $userName;
    }

    public function getUserName(): string
    {
        return $this->userName;
    }
}