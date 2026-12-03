
<?php
date_default_timezone_set('UTC');

$start = time();
$count = 0;

while (true) {
    $count++;

    echo "[" . date('Y-m-d H:i:s') . "] PHP is running! Heartbeat #" . $count . PHP_EOL;

    flush();
    sleep(60);
}
