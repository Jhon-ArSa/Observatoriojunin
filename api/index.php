<?php

$temporaryDirectory = '/tmp/qaway/views';

if (! is_dir($temporaryDirectory) && ! mkdir($temporaryDirectory, 0775, true) && ! is_dir($temporaryDirectory)) {
    throw new RuntimeException('Unable to create the temporary view directory.');
}

require __DIR__.'/../public/index.php';
