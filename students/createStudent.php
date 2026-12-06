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
    sendError(400, $err);
    logError($err);
} catch (Exception $exception) {
    sendError(500, 'Произошла ошибка при создании студента');
    logError($exception->getMessage());
}
