<?php

require_once dirname(__DIR__) . "/../include.php";

global $db;

$pgQueryStr = file_get_contents(dirname(__DIR__) . "/../sql/script.sql");

try {
    $db->exec($pgQueryStr);
} catch (PDOException $exception) {
    sendError(500, ISE);
    logError($exception->getMessage());
}

    

