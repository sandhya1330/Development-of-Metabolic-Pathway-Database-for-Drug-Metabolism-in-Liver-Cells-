<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['smiles'])) {
    $smiles = urlencode($_POST['smiles']);
    $redirectURL = "http://www.swissadme.ch/?smiles=$smiles";
    header("Location: $redirectURL");
    exit();
} else {
    echo "No SMILES provided.";
}
?>
