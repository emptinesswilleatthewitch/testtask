<?php

require_once dirname(__DIR__, 2) . "/include.php";

try {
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
    sendError(400, $err);
    logError($err);
} catch (Exception $exception) {
    sendError(500, ISE);
    logError($exception->getMessage());
}


