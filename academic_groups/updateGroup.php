<?php

require_once __DIR__ . "/../include.php";

try {
    $groupParams = array('name', 'faculty_id');
    extract(checkAndPrepareParams([], $groupParams));

    checkMethod("PATCH");

    $queryValue = extractQuery();

    $sql = file_get_contents(__DIR__ . '/sql/readGroup.sql');
    $sth = $db->prepare($sql);
    $sth->bindParam(':id', $queryValue, PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }

    $fetchedResult = $sth->fetch(PDO::FETCH_ASSOC);

    if (!isset($name)) {
        $name = $fetchedResult['name'];
    }
    if (!isset($faculty_id)) {
        $surname = $fetchedResult['faculty_id'];
    }

    $sql = file_get_contents(__DIR__ . '/sql/updateGroup.sql');
    $sth = $db->prepare($sql);
    $sth->bindParam(':name', $name);
    $sth->bindParam(':faculty_id', $faculty_id, PDO::PARAM_INT);
    $sth->bindParam(':id', $queryValue, PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }
    sendSuccess(200, $sth->fetch(PDO::FETCH_ASSOC));
} catch (InvalidArgumentException $exception) {
    sendError(400, $exception->getMessage());
    logError($exception->getMessage());
} catch (Exception $exception) {
    echo(print_r($sth->errorInfo(), true));
    sendError(500, ISE);
    logError($exception->getMessage());
}
