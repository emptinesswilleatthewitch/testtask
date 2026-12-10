<?php

require_once dirname(__DIR__, 2) . "/include.php";

try {
    checkMethod("POST");

    $groupParams = ['name', 'faculty_id'];
    extract(checkAndPrepareParams($groupParams, []));

    $sql = file_get_contents(__DIR__ . "/sql/createGroup.sql");
    dbQuery($groupParams, $sql);

    sendSuccess(200, null);
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    logError($err);
    sendError(400, $err);
} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, 'Произошла ошибка при создании студента');
}
