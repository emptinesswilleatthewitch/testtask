<?php

require_once dirname(__DIR__, 2) . "/include.php";

try {
    global $db;
    $facultyParams = array('name', 'name_abbr');

    extract(checkAndPrepareParams([], $facultyParams));

    checkMethod("PATCH");

    $queryValue = extractQuery();

    $sql = file_get_contents(__DIR__ . '/sql/readFaculty.sql');
    $sth = $db->prepare($sql);
    $sth->bindParam(':id', $queryValue, PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }

    $fetchedResult = $sth->fetch(PDO::FETCH_ASSOC);

    if (!isset($name)) {
        $name = $fetchedResult['name'];
    }
    if (!isset($name_abbr)) {
        $surname = $fetchedResult['name_abbr'];
    }

    $sql = file_get_contents(__DIR__ . '/sql/updateFaculty.sql');

    $result = dbQuery([...$facultyParams, 'id'], $sql);

    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }
    sendSuccess(200, $result);
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    logError($err);
    sendError(400, $err);
} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, INTERNAL_SERVER_ERROR);
}


