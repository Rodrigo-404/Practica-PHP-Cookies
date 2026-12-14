<?php

namespace utils;

use models\ErrorObject;

class ErrorRecompilation
{
    /**
     * Recopila los errores mediante un callback.
     * @param callable $callback Condición que filtra mediante una función de fecha con el elemento el errorObject.
     * @param ErrorObject[] $errorObjects Contiene los objetos de error.
     * @return string[]
     */
    public static function recopilateErrorsOnCamps(callable $callback, array $errorObjects): array {
        return array_map(fn($e) => $e->getErrorMessage(),
            array_filter($errorObjects, $callback),
        );
    }
}