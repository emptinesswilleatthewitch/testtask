<?php

require_once __DIR__ . "/../include.php";

try {
    $stud_params = array('name', 'surname', 'second_surname', 'group_id');
    extract(checkAndPrepareParams([], $stud_params));

    checkMethod("PATCH");
    $queryValue = extractQuery();

    $sql = file_get_contents(__DIR__ . '/sql/updateStudent.sql');
    $sth = $db->prepare($query);
    $sth->bindParam(':id', $queryValue, PDO::PARAM_INT);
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
    $sth = $db->prepare($query);
    $sth->bindParam(':name', $name);
    $sth->bindParam(':surname', $surname);
    $sth->bindParam(':second_surname', $second_surname);
    $sth->bindParam(':group_id', $group_id);
    $sth->bindParam(':id', $queryValue, PDO::PARAM_INT);
    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }
    sendSuccess(200, $sth->fetch(PDO::FETCH_ASSOC));
} catch (InvalidArgumentException $exception) {
    sendError(400, $exception->getMessage());
    logError($exception->getMessage());
} catch (Exception $exception) {
    sendError(500, 'Произошла ошибка при создании студента');
    logError($exception->getMessage());
}


