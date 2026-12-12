<?php

require_once dirname(__DIR__, 2) . "/include.php";

try {
    global $db;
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
    $result = dbQuery([...$groupParams, 'id'], $sql);
    sendSuccess(200, $result);
} catch (InvalidArgumentException $exception) {
    logError($exception->getMessage());
    sendError(400, $exception->getMessage());
} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, INTERNAL_SERVER_ERROR);
}
