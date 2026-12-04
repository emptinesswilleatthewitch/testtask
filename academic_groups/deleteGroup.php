<?php

require_once __DIR__ . "/../include.php";

$uri = parse_url($_SERVER["REQUEST_URI"]);     

$query = $uri["query"] ?: '';
$queryValue = null;
$pgQueryStr = ""; 

try {
    checkMethod("DELETE");
    $queryValue = extractQuery($query, ACCESS_FIELD);
} catch (InvalidArgumentException $e) {
    $err = $e->getMessage();
    sendError(400, $err);
    log_error($err);
}

try {
    if (pg_query($dbconn, "BEGIN") === false) {
        throw new Exception(pg_last_error($dbconn));
    }

    $result = null;
    $pgQueryStr = "DELETE FROM academic_groups WHERE ACCESS_FIELD = $1";
    if (($result = pg_query_params($dbconn, $pgQueryStr, array($value))) === false) {
        if (pg_query($dbconn, "ROLLBACK") === false) {
            throw new Exception(pg_last_error($dbconn));
        }                                                       
        throw new Exception(pg_last_error($dbconn));
    }

    $rowsAffected = pg_affected_rows($result);

    if (pg_query($dbconn, "COMMIT") === false) {
        throw new Exception(pg_last_error($dbconn));
    }

    $jsonResponse = array("rows_deleted" => $result);
} catch (Exception $e) {
    sendError(500, ISE);
    log_error($e->getMessage());
    pg_query($dbconn, "ROLLBACK"); 
}

sendSuccess(200, $jsonResponse);
