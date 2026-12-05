<?php

require_once __DIR__ . "/../include.php";

try {
    $facultyParams = array('name', 'name_abbr');
    extract(checkAndPrepareParams([], $facultyParams));

    checkMethod("PATCH");

    $queryValue = extractQuery();

    $sql = file_get_contents(__DIR__ . '/sql/readFaculty.sql');
    $sth = $db->prepare($query);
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
    $sth = $db->prepare($query);
    $sth->bindParam(':name', $name);
    $sth->bindParam(':name_abbr', $name_abbr);
    $sth->bindParam(':id', $queryValue, PDO::PARAM_INT);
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


