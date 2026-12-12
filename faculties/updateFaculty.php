<?php

require_once dirname(__DIR__) . '/include.php';

try {
    global $db;

    $extractedParams = checkAndPrepareParams([], ['name', 'name_abbr']);

    checkMethod('PATCH');

    $extractedParams['id'] = extractQuery();

    $sql = file_get_contents(__DIR__ . '/sql/readFaculty.sql');
    $sth = $db->prepare($sql);
    $sth->bindParam(':id', $extractedParams['id'], PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }

    $fetchedResult = $sth->fetch(PDO::FETCH_ASSOC);

    if (!isset($extractedParams['name'])) {
        $extractedParams['name'] = $fetchedResult['name'];
    }
    if (!isset($extractedParams['name_abbr'])) {
        $extractedParams['name_abbr'] = $fetchedResult['name_abbr'];
    }

    $sql = file_get_contents(__DIR__ . '/sql/updateFaculty.sql');

    $result = dbQuery($extractedParams, $sql);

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


