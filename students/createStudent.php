<?php

require_once dirname(__DIR__, 2) . "/include.php";

try {
    global $db;
    $stud_params = array('name', 'surname', 'second_surname', 'group_id');
    checkMethod('POST');
    extract(
        checkAndPrepareParams(
            $stud_params, []
        )
    );

    $sql = file_get_contents(__DIR__ . '/sql/createStudent.sql');

    $sth = $db->prepare($sql);

    dbQuery($stud_params, $sql);

    sendSuccess(200, null);
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    logError($err);
    sendError(400, $err);
} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, INTERNAL_SERVER_ERROR);
}
