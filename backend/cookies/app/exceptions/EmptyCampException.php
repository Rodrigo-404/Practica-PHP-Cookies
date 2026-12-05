<?php
namespace exceptions;

use JetBrains\PhpStorm\Pure;
use Throwable;

class EmptyCampException extends \Exception
{
    private array $campos;
    #[Pure]
    public function __construct(string $message = "", array $campos = [], int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->campos = $campos;
    }

    public function getCampos(): array
    {
        return $this->campos;
    }
}