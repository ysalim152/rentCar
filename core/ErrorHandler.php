<?php

class ErrorHandler
{
    public static function register(): void
    {
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
    }

    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): bool
    {
        $errorTypes = [
            E_ERROR => 'ERROR',
            E_WARNING => 'WARNING',
            E_PARSE => 'PARSE ERROR',
            E_NOTICE => 'NOTICE',
            E_CORE_ERROR => 'CORE ERROR',
            E_CORE_WARNING => 'CORE WARNING',
            E_COMPILE_ERROR => 'COMPILE ERROR',
            E_COMPILE_WARNING => 'COMPILE WARNING',
            E_USER_ERROR => 'USER ERROR',
            E_USER_WARNING => 'USER WARNING',
            E_USER_NOTICE => 'USER NOTICE',
            E_STRICT => 'STRICT',
            E_RECOVERABLE_ERROR => 'RECOVERABLE ERROR',
            E_DEPRECATED => 'DEPRECATED',
            E_USER_DEPRECATED => 'USER DEPRECATED',
        ];

        $errorType = $errorTypes[$errno] ?? 'UNKNOWN';
        $errorMessage = sprintf(
            "%s: %s in %s on line %d",
            $errorType,
            $errstr,
            $errfile,
            $errline
        );

        error_log($errorMessage);

        if ($errno === E_USER_ERROR || $errno === E_ERROR || $errno === E_PARSE) {
            self::showErrorPage(500, 'Une erreur grave s\'est produite.');
            exit;
        }

        return true;
    }

    public static function handleException(Throwable $exception): void
    {
        $errorMessage = sprintf(
            "Exception: %s in %s on line %d",
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine()
        );

        error_log($errorMessage);
        error_log($exception->getTraceAsString());

        self::showErrorPage(500, 'Une erreur s\'est produite.');
    }

    private static function showErrorPage(int $code, string $message): void
    {
        header("HTTP/1.1 $code");
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Erreur <?= $code ?></title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    margin: 0;
                    padding: 0;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                }
                .error-container {
                    background: white;
                    border-radius: 10px;
                    padding: 2rem;
                    text-align: center;
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
                    max-width: 500px;
                }
                h1 {
                    color: #e74c3c;
                    font-size: 3rem;
                    margin: 0;
                }
                p {
                    color: #333;
                    font-size: 1.1rem;
                    margin: 1rem 0;
                }
                a {
                    display: inline-block;
                    margin-top: 1.5rem;
                    padding: 0.75rem 1.5rem;
                    background: #667eea;
                    color: white;
                    text-decoration: none;
                    border-radius: 5px;
                    transition: background 0.3s;
                }
                a:hover {
                    background: #764ba2;
                }
            </style>
        </head>
        <body>
            <div class="error-container">
                <h1><?= $code ?></h1>
                <p><?= htmlspecialchars($message) ?></p>
                <a href="/">Retour à l'accueil</a>
            </div>
        </body>
        </html>
        <?php
    }
}
