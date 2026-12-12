<?php

require_once dirname(__DIR__) . '/include.php';

try {
    global $db;
    $extractedParams = checkAndPrepareParams([], ['name', 'surname', 'second_surname', 'group_id']);

    checkMethod('PATCH');
    $extractedParams['id'] = extractQuery();

    $sql = file_get_contents(__DIR__ . '/sql/readStudent.sql');
    $sth = $db->prepare($sql);
    $sth->bindParam(':id', $extractedParams['id'], PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }

    $fetchedResult = $sth->fetch(PDO::FETCH_ASSOC);

    if (!isset($extractedParams['name'])) {
         $extractedParams['name'] = $fetchedResult['name'];
    }
    if (!isset($extractedParams['surname'])) {
         $extractedParams['surname'] = $fetchedResult['surname'];
    }
    if (!isset($extractedParams['second_surname'])) {
         $extractedParams['second_surname'] = $fetchedResult['second_surname'];
    }
    if (!isset($extractedParams['group_id'])) {
         $extractedParams['group_id'] = $fetchedResult['group_id'];
    }

    $sql = file_get_contents(__DIR__ . '/sql/updateStudent.sql');

    $result = dbQuery($extractedParams, $sql);

    sendSuccess(200, $result);
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    logError($err);
    sendError(400, $err);
} catch (Exception $exception) {
    sendError(500, INTERNAL_SERVER_ERROR);
    logError($exception->getMessage());
}


