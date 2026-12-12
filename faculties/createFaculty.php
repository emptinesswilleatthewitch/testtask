<?php

require_once dirname(__DIR__, 2) . "/include.php";

try {
    checkMethod("POST");

    $facultyParams = ['name', 'name_abbr']; 

    extract(checkAndPrepareParams(['name', 'name_abbr'], []));

    $sql = file_get_contents(__DIR__ . "/sql/createFaculty.sql");
    dbQuery($facultyParams, $sql);
    sendSuccess(200, null);
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    logError($err);
    sendError(400, $err);
} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, INTERNAL_SERVER_ERROR);
}
