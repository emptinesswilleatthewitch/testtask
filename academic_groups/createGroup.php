<?php

require_once dirname(__DIR__) . '/include.php';

try {
    checkMethod('POST');

    $extractedParams = checkAndPrepareParams(['name', 'faculty_id'], []);

    $sql = file_get_contents(__DIR__ . '/sql/createGroup.sql');
    dbQuery($extractedParams, $sql);

    sendSuccess(200, null);
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    logError($err);
    sendError(400, $err);
} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, INTERNAL_SERVER_ERROR);
}
