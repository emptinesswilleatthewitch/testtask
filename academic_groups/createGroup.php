<?php

require_once __DIR__ . "/../include.php";

try {
    checkMethod("POST");
    extract(checkAndPrepareParams(['name', 'faculty_id'], []));

    $sql = file_get_contents(__DIR__ . "/sql/createGroup.sql");
    $sth = $db->prepare($sql);
    $sth->bindParam(":name", $name);
    $sth->bindParam(":faculty_id", $faculty_id, PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }
    sendSuccess(200, null);
} catch (InvalidArgumentException $exception) {
    sendError(400, $exception->getMessage());
    logError($exception->getMessage());
} catch (Exception $exception) {
    sendError(500, 'Произошла ошибка при создании студента');
    logError($exception->getMessage());
}
