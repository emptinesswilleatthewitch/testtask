<?php

require_once dirname(__DIR__) . "/include.php";

try {
    global $db;

    $extractedParams = checkAndPrepareParams([], ['name', 'faculty_id']);

    checkMethod('PATCH');

    $extractedParams['id'] = extractQuery();

    $sql = file_get_contents(__DIR__ . '/sql/readGroup.sql');
    $sth = $db->prepare($sql);
    $sth->bindParam(':id', $extractedParams['id'], PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }

    $fetchedResult = $sth->fetch(PDO::FETCH_ASSOC);

    if (!isset($extractedParams['name'])) {
        $extractedParams['name'] = $fetchedResult['name'];
    }
    if (!isset($extractedParams['faculty_id'])) {
        $extractedParams['faculty_id'] = $fetchedResult['faculty_id'];
    }

    $sql = file_get_contents(__DIR__ . '/sql/updateGroup.sql');
    $result = dbQuery($extractedParams, $sql);
    sendSuccess(200, $result);
} catch (InvalidArgumentException $exception) {
    logError($exception->getMessage());
    sendError(400, $exception->getMessage());
} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, INTERNAL_SERVER_ERROR);
}
