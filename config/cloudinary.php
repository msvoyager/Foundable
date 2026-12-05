<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(
    dirname(__DIR__)
);

$dotenv->safeLoad();

use Cloudinary\Cloudinary;

$cloudinary = new Cloudinary(
    $_ENV['CLOUDINARY_URL']
);


?>