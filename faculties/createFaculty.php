<?php

require_once __DIR__ . "/../include.php";

function facultyCheckValues(array $payload)  
{
    foreach ($payload as $key => $value) { 
        if ($value = "") {
            throw new InvalidArgumentException("получено пустое поле");
        }
        switch ($key) {
            case "name":
            case "name_abbr":
                break;
            default:
                throw new InvalidArgumentException("ожидалось поле name, name_abbr; получено $key");
                break;
        } 
    }
}

$rawPayload = file_get_contents("php://input");
$payload = json_decode($rawPayload, true);

try {
    checkMethod("POST");
    if (($pc = count($payload)) !== 2) {
        throw new InvalidArgumentException ("ожидалось 2 поля в json, получено $pc");
    }
    facultyCheckValues($payload);
} catch (InvalidArgumentException $e) {
    sendError(400, $e->getMessage());
    log_error($e->getMessage());
}

$payload = array_values($payload);
$pgQueryStr = sprintf("INSERT INTO students (%s, %s) VALUES ($1, $2)", 
    key($payload[0]), key($payload[1])
);

postgresTransaction($pgQueryStr, $payload);

sendSuccess(200, null);

