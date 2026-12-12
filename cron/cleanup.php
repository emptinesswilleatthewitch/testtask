<?php

require_once dirname(__DIR__, 2) . "/include.php";
try {
    global $db;

    $pgQueryStr = file_get_contents(dirname(__DIR__, 2) . "/sql/script.sql");

    try {
        $db->exec($pgQueryStr);
    } catch (PDOException $exception) {
        sendError(500, INTERNAL_SERVER_ERROR);
        logError($exception->getMessage());
    }

} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, INTERNAL_SERVER_ERROR);
}
