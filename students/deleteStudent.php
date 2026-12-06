<?php

require_once dirname(__DIR__, 2) . "/include.php";



try {
    global $db;
    checkMethod("DELETE");
    $queryValue = extractQuery();

    $sql = file_get_contents(__DIR__ . "/sql/deleteStudent.sql");
    $sth = $db->prepare($sql);
    $sth->bindParam(":id", $queryValue, PDO::PARAM_INT);

    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }

    sendSuccess(200, $sth->fetch(PDO::FETCH_ASSOC));
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    sendError(400, $err);
    logError($err);
} catch (Exception $exception) {
    sendError(500, 'Произошла ошибка при создании студента');
    logError($exception->getMessage());
}



