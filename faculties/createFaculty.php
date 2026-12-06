<?php

require_once dirname(__DIR__, 2) . "/include.php";

try {
    checkMethod("POST");

    $facultyParams = ['name', 'name_abbr']; 

    extract(checkAndPrepareParams(['name', 'name_abbr'], []));

    $sql = file_get_contents(__DIR__ . "/sql/createFaculty.sql");
    $dbQuery($facultyParams, $sql);
    sendSuccess(200, null);
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    sendError(400, $err);
    logError($err);
} catch (Exception $exception) {
    sendError(500, 'Произошла ошибка при создании студента');
    logError($exception->getMessage());
}
