<?php

require_once __DIR__ . "/../include.php";

$uri = parse_url($_SERVER["REQUEST_URI"]);     
$query = $uri["query"] ?: '';

$queryValue = "";
$extractedData = "";
$jsonResponse = null; 

try {
    checkMethod("GET");
    if (query !== "") { //вот тут кароче две проверки одного и того же; плохо
        $queryValue = extractQuery($query, ACCESS_FIELD);
        $pgQueryStr = "SELECT * FROM students WHERE {$col} = $1";
        if (($jsonResponse = pg_query_params($dbconn, $pgQueryStr, array($queryValue))) === false) {
            throw new Exception(pg_last_error($dbconn));
        }
        $jsonResponse = pg_fetch_all($jsonResponse);
    } else {
        $pgQueryStr = "SELECT * FROM students";
        if (($jsonResponse = pg_query($dbconn, $pgQueryStr)) === false) {
            throw new Exception(pg_last_error($dbconn));
        }
    }
} catch (InvalidArgumentException $e) {
    $err = $e->getMessage();
    sendError(400, $err);
    log_error($err);
} catch (Exception $e) {
    sendError(500, ISE);
    log_error($e->getMessage());
}

sendSuccess(200, $jsonResponse);
