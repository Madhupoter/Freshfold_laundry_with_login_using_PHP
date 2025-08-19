<?php
header('Content-Type: text/plain');
echo "PHP is working! Time: " . date('Y-m-d H:i:s');
if ($_POST) {
    echo "\nPOST data received: " . print_r($_POST, true);
}
?>