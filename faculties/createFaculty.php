<?php

require_once __DIR__ . "/../include.php";

try {
    checkMethod("POST");
    extract(checkAndPrepareParams(['name', 'name_abbr'], []));

    $sql = file_get_contents(__DIR__ . "/sql/createFaculty.sql");
    $sth = $db->prepare($sql);
    $sth->bindParam(":name", $name);
    $sth->bindParam(":name_abbr", $name_abbr);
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
