<?php

define ("PGSQL_CRED_FILEPATH", __DIR__ . "/credentials/pgsql.txt");
define ("ERR_LOG_PATH", "../logs/log_api_error");
define ("ISE", "внутренняя ошибка сервера");
define ("ACCESS_FIELD", "id");

$dbconn = null;

try {
    if (($fd = fopen(PGSQL_CRED_FILEPATH, "r")) === false) {
       throw new Exception ("не удалось открыть credentials/pgsql.txt");
    }
    if (($credentials = fread($fd, filesize(PGSQL_CRED_FILEPATH))) === false) {
        throw new Exception ("не удалось прочитать файл credentials/pgsql.txt"); 
    }
    if (!$dbconn = pg_connect($credentials)) {
        throw new Exception ("не удалось подключиться к бд");
    }
    fclose($fd);
} catch (Exception $e) {
    log_error($e->getMessage()); 
    sendError(500, "внутренняя ошибка сервера");
    exit();
}

function log_error(string $errMsg) 
{
    error_log(date("y:m:d h:i:s") . " " . $errMsg, 3, ERR_LOG_PATH);
}

function sendError(int $code, string $errMsg) 
{
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode(["error" => $errMsg, "success" => false]);
} 

function sendSuccess(int $code, ?array $jsonValues)
{
    header('Content-Type: application/json');
    http_response_code($code);
    if ($jsonValues !== null) {
        echo json_encode($jsonValues, ["success" => true]);
    } else {
        echo json_encode(["success" => true]);
    }
}

function checkPayloadFields(array $expected, array $payload): true
{
    foreach ($payload as $key => $value) {
        if (!array_key_exists($key, $expected)) {
            throw new InvalidArgumentException("неправильное поле в json"); 
        }
    }
    return true;
}

function extractQuery(string $query, string $accessField): string 
{
    $value = null;
    if ($query !== "") {
        if (str_contains($query, "&")) {
            throw new InvalidArgumentException ("несколько query параметров не поддерживются");  
        }
        if (count(($queryExpl = explode("=", $query, 2))) !== 2) {
            throw new InvalidArgumentException("неправильный формат query параметра");
        }
        if ($queryExpl[0] !== ACCESS_FIELD) {
            throw new InvalidArgumentException("неправильное lhs значение query параметра");
        }
        $value = $queryExpl[1] ?? throw new InvalidArgumentException("пустое rhs значение query параметра"); 
    } else {
        throw new InvalidArgumentException("пустой query параметр");
    }
    return $value;
}

function checkMethod(string $method) 
{
    if ($_SERVER["REQUEST_METHOD"] !== $method) { 
        throw new InvalidArgumentException ("ожидался метод $method, получен {$_SERVER["REQUEST_METHOD"]}");
    }
}

function postgresTransaction(string $pgQueryStr, array $params): PgSql\Result
{
    global $dbconn;
    $result = null;
    try {
        if (pg_query($dbconn, "BEGIN") === false) {
            throw new Exception(pg_last_error($dbconn));
        }
        if (($result = pg_query_params($dbconn, $pgQueryStr, $params)) === false) { 
            throw new Exception(pg_last_error($dbconn));
        }
        if (pg_query($dbconn, "COMMIT") === false) {
            throw new Exception(pg_last_error($dbconn));
        }  
    } catch (Exception $e) {
        sendError(500, ISE);
        log_error($e->getMessage());
        pg_query($dbconn, "ROLLBACK"); 
    }
    return $result;
}

function extractPayload(array $expected, array $payload): array 
{
    $extracted = [];
    foreach ($expected as $key => $_) {
        if (array_key_exists($payload, $key)) {
            $extracted[] = $payload[$key];
        } else {
            throw InvalidArgumentException("неизвестное поле в json");
        }
    }
    return $extracted;
}
