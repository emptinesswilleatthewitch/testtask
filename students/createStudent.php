<?php

require_once __DIR__ . "/../include.php";

function studentCheckValues(array $payload)  
{
    foreach ($payload as $key => $value) { 
        if ($value = "") {
            throw new InvalidArgumentException("получено пустое поле");
        }
        switch ($key) {
            case "name":
            case "surname":
            case "second_surname":
                if (strlen($value) > 64) { 
                    throw new InvalidArgumentException("длина name, surname и second_surname должна быть не больше 64");
                }
                break;
            case "group_name":
                if (strlen($value) > 10) {
                    throw new InvalidArgumentException("длина group_name должна быть не более 10");
                }
                break;
            default:
                throw new InvalidArgumentException("ожидалось поле name, surname, second_surname или group_name; получено $key");
                break;
        } 
    }
}

$rawPayload = file_get_contents("php://input");
$payload = json_decode($rawPayload, true);

try {
    checkMethod("POST");
    if (($pc = count($payload)) !== 4) {
        throw new InvalidArgumentException ("ожидалось 4 поля в json, получено $pc");
    }
    studentCheckValues($payload);
} catch (InvalidArgumentException $e) {
    sendError(400, $e->getMessage());
    log_error($e->getMessage());
}

$payload = array_values($payload);
$pgQueryStr = sprintf("INSERT INTO students (%s, %s, %s, %s) VALUES ($1, $2, $3, $4)", 
    key($payload[0]), key($payload[1]), key($payload[2]), key($payload[3])
);

postgresTransaction($pgQueryStr, $payload);

sendSuccess(200, null);
