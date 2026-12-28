<?php

// Punto de entrada para Vercel (runtime vercel-php).
// Sin esto, Laravel toma "/api" como carpeta base y lo quita de las rutas.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/../public/index.php';

require __DIR__.'/../public/index.php';
