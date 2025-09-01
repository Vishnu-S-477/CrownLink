<?php
$file = "D:\\Development\\FinalUpload\\Proof.png";
$cmd = '"D:\\DATA_BASE\\mc.exe" --config-dir "C:\\Users\\Vishnu S\\mc" cp "' . $file . '" "www/crownlink"';
echo($cmd);
exec($cmd, $output, $return);
// echo "<pre>";
// print_r($output);
// echo "Return code: $return\n";
// echo "</pre>";
?>
