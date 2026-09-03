<?php

$routeFiles = glob(app_path('Modules/*/Routes/*.php')) ?: [];
sort($routeFiles);

foreach ($routeFiles as $routeFile) {
    if (basename($routeFile) === 'settings.php') {
        continue;
    }

    require $routeFile;
}
