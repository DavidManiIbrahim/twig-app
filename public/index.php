<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

// Load templates
$loader = new FilesystemLoader(__DIR__ . '/../templates');

// Initialize Twig
$twig = new Environment($loader);

// Render template
echo $twig->render('index.twig', [
    'title' => 'My Twig App',
    'name' => 'David Mani Ibrahim'
]);
