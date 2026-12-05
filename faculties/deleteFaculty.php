<?php

require_once __DIR__ . "/../include.php";


try {
    checkMethod("DELETE");
    $queryValue = extractQuery();
    $sql = file_get_contents(__DIR__ . "/sql/deleteFaculty.sql");
    $db = new PDO;
    $sth = $db->prepare($sql);
    $sth->bindParam(":id", $queryValue, PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }

    sendSuccess(200, $sth->fetch(PDO::FETCH_ASSOC));
} catch (InvalidArgumentException $exception) {
    sendError(400, $exception->getMessage());
    logError($exception->getMessage());
} catch (Exception $exception) {
    sendError(500, ISE);
    logError($exception->getMessage());
}

