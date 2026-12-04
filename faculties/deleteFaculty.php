<?php

require_once __DIR__ . "/../include.php";

$uri = parse_url($_SERVER["REQUEST_URI"]);     

$query = $uri["query"] ?: '';
$queryValue = null;
$pgQueryStr = "DELETE FROM faculties WHERE " . ACCESS_FIELD . " = $1";

try {
    checkMethod("DELETE");
    $queryValue = extractQuery($query, ACCESS_FIELD);
} catch (InvalidArgumentException $e) {
    $err = $e->getMessage();
    sendError(400, $err);
    log_error($err);
}

$result = postgresTransaction($pgQueryStr, array($queryValue));
$rowsAffected = pg_affected_rows($result);

sendSuccess(200, $jsonResponse);

