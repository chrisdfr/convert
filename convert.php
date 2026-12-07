#!/usr/bin/env php
<?php

/**
 * convert.php
 */

declare(strict_types=1);

use ChrisDfr\Convert\Convert;

// Est-on bien en mode console ?
if(php_sapi_name() !== "cli") {
    fwrite(STDERR, basename(__FILE__) . " : Script utilisable uniquement en ligne de commande." . PHP_EOL);
    exit(1);
}

/**
 * Afficher une erreur et quitter
 *  
 * @return never
 */
function exceptionHandler(Throwable $exception): never
{
    fwrite(STDERR, basename(__FILE__) . ": " . $exception->getMessage() . PHP_EOL);
    fwrite(STDERR, "Saisissez « convert.php --help » pour plus d'informations." . PHP_EOL);
    exit(1);
}

set_exception_handler("exceptionHandler");

// Autoload de composer
require __DIR__ . "/vendor/autoload.php";

$convert = new Convert();
$convert->run();

// Fin du script
exit(0);
