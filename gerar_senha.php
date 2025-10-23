<?php
$senha = "12345"; // a senha que você quer usar
echo "Nova senha gerada:<br>";
echo password_hash($senha, PASSWORD_DEFAULT);
