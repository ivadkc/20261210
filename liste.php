<?php

require_once __DIR__ . "/lib/database.php";
require_once __DIR__ . "/lib/incidents.php";

$pdo = obtenirConnexion();

$incidents = obtenirTousLesIncidents($pdo);

echo "<pre>";
print_r($incidents);
echo "</pre>";