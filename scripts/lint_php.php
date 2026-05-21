<?php
$root = dirname(__DIR__);
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$errors = [];
$allowedDirs = ['vendor', 'storage', 'node_modules', '.git'];
foreach ($iterator as $file) {
    if (!$file->isFile()) continue;
    $path = $file->getPathname();
    if (substr($path, -4) !== '.php') continue;
    $rel = str_replace($root . DIRECTORY_SEPARATOR, '', $path);
    foreach ($allowedDirs as $d) {
        if (stripos($rel, $d . DIRECTORY_SEPARATOR) === 0) continue 2;
    }
    $cmd = escapeshellcmd(PHP_BINARY ?? 'php') . ' -l ' . escapeshellarg($path) . ' 2>&1';
    $output = [];
    $ret = 0;
    exec($cmd, $output, $ret);
    if ($ret !== 0) {
        $errors[$rel] = implode("\n", $output);
    }
}
if (count($errors) === 0) {
    echo "OK - no syntax errors found\n";
    exit(0);
}
foreach ($errors as $file => $msg) {
    echo "ERROR in $file:\n";
    echo $msg . "\n\n";
}
exit(1);
