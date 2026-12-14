<?php
namespace models;

class ErrorObject
{
    private mixed $element;
    private string $errorMessage;

    /**
     * @param mixed $element
     * @param string $errorMessage
     */
    public function __construct(mixed $element, string $errorMessage)
    {
        $this->element = $element;
        $this->errorMessage = $errorMessage;
    }

    public function getElement(): mixed
    {
        return $this->element;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }
}