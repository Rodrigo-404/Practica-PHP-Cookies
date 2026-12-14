<?php
namespace exceptions;

use JetBrains\PhpStorm\Pure;
use Throwable;

class HtmlElementNotExistsException extends \Exception {
    protected array $elements = [];

    #[Pure]
    public function __construct(string $message = "", array $elements = [], int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->elements[] = $elements;
    }
}