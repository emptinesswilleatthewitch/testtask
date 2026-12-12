<?php

require_once dirname(__DIR__, 2) . "/include.php";

try {
    global $db;
    checkMethod("GET");
    $queryValue = extractQuery();

    if (empty($queryValue)) {
        $sql = file_get_contents(__DIR__ . '/sql/readStudents.sql');
    } else {
        $sql = file_get_contents(__DIR__ . '/sql/readStudent.sql');
    }

    $sth = $db->prepare($sql);
    $sth->bindParam(':id', $queryValue, PDO::PARAM_INT);

    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }
    sendSuccess(200, $sth->fetch(PDO::FETCH_ASSOC));
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    logError($err);
    sendError(400, $err);
} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, INTERNAL_SERVER_ERROR);
}
