<?php
spl_autoload_register(function ($class) {
    $prefix = 'Ksfraser\\YoutubeUploader\\';
    $baseDir = __DIR__ . '/../src/Ksfraser/YoutubeUploader/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) === 0) {
        $rel = str_replace('\\', '/', substr($class, $len));
        $file = $baseDir . $rel . '.php';
        if (file_exists($file)) {
            require $file;
        }
        return;
    }
    $prefix2 = 'Ksfraser\\YoutubeUploader\\Tests\\';
    $baseDir2 = __DIR__ . '/';
    $len2 = strlen($prefix2);
    if (strncmp($prefix2, $class, $len2) === 0) {
        $rel = str_replace('\\', '/', substr($class, $len2));
        $file = $baseDir2 . $rel . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});
require_once __DIR__ . '/Unit/InMemoryTokenStore.php';
require_once __DIR__ . '/Unit/FakeYoutubeApiClient.php';
