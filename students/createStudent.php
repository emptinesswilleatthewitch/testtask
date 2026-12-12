<?php

require_once dirname(__DIR__) . '/include.php';

try {
    global $db;
    checkMethod('POST');

    $extractedParams = checkAndPrepareParams(['name', 'surname', 'second_surname', 'group_id'], []);
    var_dump($extractedParams);

    $sql = file_get_contents(__DIR__ . '/sql/createStudent.sql');

    $sth = $db->prepare($sql);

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
