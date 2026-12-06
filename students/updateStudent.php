<?php

require_once dirname(__DIR__, 2) . "/include.php";

try {
    global $db;
    $stud_params = array('name', 'surname', 'second_surname', 'group_id');
    extract(checkAndPrepareParams([], $stud_params));

    checkMethod("PATCH");
    $id = extractQuery();

    $sql = file_get_contents(__DIR__ . '/sql/readStudent.sql');
    $sth = $db->prepare($sql);
    $sth->bindParam(':id', $id, PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }

    $fetchedResult = $sth->fetch(PDO::FETCH_ASSOC);

    if (!isset($name)) {
         $name = $fetchedResult['name'];
    }
    if (!isset($surname)) {
        $surname = $fetchedResult['surname'];
    }
    if (!isset($second_surname)) {
        $second_surname = $fetchedResult['second_surname'];
    }
    if (!isset($group_id)) {
        $group_id = $fetchedResult['group_id'];
    }

    $sql = file_get_contents(__DIR__ . '/sql/updateStudent.sql');

    $result = dbQuery([...$stud_params, 'id'], $sql);

    sendSuccess(200, $result);
} catch (InvalidArgumentException $exception) {
    $err = $exception->getMessage();
    sendError(400, $err);
    logError($err);
} catch (Exception $exception) {
    logError($exception->getMessage());
    sendError(500, 'Произошла ошибка при создании студента');
}


