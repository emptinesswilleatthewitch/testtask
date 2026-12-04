<?php

require_once __DIR__ . "/../include.php";

function facultyCheckPayloadAndReturn(array $payload): array
{
    global $argsCnt;
    $columnsValues = [];

    foreach ($payload as $key => $value) { 
        if ($value = "") {
            throw new InvalidArgumentException("получено пустое поле");
        }
        switch ($key) {
            case "name":
            case "name_abbr":
                $columnsValues[] = sprintf("%s = $%d", $key, $argsCnt++); 
                $values[] = $value; 
                break;
            default:
                throw new InvalidArgumentException("ожидалось поле name, surname, second_surname или group_name; получено $key");
                break;
        } 
    }
    return array($columnsValues, $values);
}

$uri = parse_url($_SERVER["REQUEST_URI"]);     
$pgQueryStr = "UPDATE students SET "; 
$query = $uri["query"] ?: '';
$argsCnt = 1;
$result = null;

$rawPayload = file_get_contents("php://input");
$payload = json_decode($rawPayload, true);

try {
    if (($pc = count($payload)) === 0 || $pc >= 2) {
        throw new InvalidArgumentException("неверное количество полей в json объекте; ожидалось от 0 до 2");
    }

    checkMethod("PATCH");

    [$columnsValues, $values] = facultyCheckPayloadAndReturn($payload);
    $pgQueryStr .= implode(", ", $columnsValues);

    $values[] = extractQuery($query, ACCESS_FIELD);
    $pgQueryStr .= sprintf(" WHERE id = $%d", $argsCnt++);
} catch (InvalidArgumentException $e) {
    $err = $e->getMessage();
    sendError(400, $err);
    log_error($err);
}

postgresTransaction($pgQueryStr, $values);

$rowsAffected = pg_affected_rows($result);
$jsonResponse = array("rows_affected" => $rowsAffected);
sendSuccess(200, jsonResponse);

