<?php
$motDePasseAdmin = "solid2017"; 
$hash = password_hash($motDePasseAdmin, PASSWORD_DEFAULT);

echo $hash;
