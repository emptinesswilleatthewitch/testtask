<?php

require_once __DIR__ . "/../include.php";

try {
    global $db;
    $stud_params = array('name', 'surname', 'second_surname', 'group_id');
    checkMethod("POST");
    extract(
        checkAndPrepareParams(
            $stud_params, []
        )
    );

    $sql = file_get_contents(__DIR__ . '/sql/createStudent.sql');

    $sth = $db->prepare($sql);

    $sth->bindParam(':name', $name);
    $sth->bindParam(':surname', $surname);
    $sth->bindParam(':second_surname', $second_surname);
    $sth->bindParam(':group_id', $group_id, PDO::PARAM_INT);

    $params = [
        'name' => $name,
        'surname' => $surname,
        'second_surname' => $second_surname,
        'group_id' => $group_id,
    ];

    if ($sth->execute() === false) {
        throw new Exception(print_r($sth->errorInfo(), true));
    }

    sendSuccess(200, null);
} catch (InvalidArgumentException $exception) {
    sendError(400, $exception->getMessage());
    logError($exception->getMessage());
} catch (Exception $exception) {
    sendError(500, 'Произошла ошибка при создании студента');
    logError($exception->getMessage());
}
