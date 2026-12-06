<?php

define ("PGSQL_CRED_FILEPATH", __DIR__ . "/credentials/pgsql.txt");
define ("ERR_LOG_PATH", __DIR__ . "/logs/log_api_errors.txt");
define ("ISE", "внутренняя ошибка сервера");
define ("ACCESS_FIELD", "id");

$db = null;
dbConnect();

function dbConnect(): void
{
    global $db;

    try {
        if (($fd = fopen(PGSQL_CRED_FILEPATH, 'r')) === false) {
            throw new Exception("не удалось открыть credentials/pgsql.txt");
        }
        if (($credentials = fread($fd, filesize(PGSQL_CRED_FILEPATH))) === false) {
            throw new Exception('не удалось прочитать файл credentials/pgsql.txt');
        }
        fclose($fd);
        $credentialsExpl = explode(" ", $credentials);
        $host = $credentialsExpl[0];
        $dbname = $credentialsExpl[1];
        $user = explode('=', $credentialsExpl[2])[1];
        $password = explode('=', $credentialsExpl[3])[1];
        $db = new PDO(
            'pgsql:' . $host . ';'  . $dbname,
            $user, $password

        );
    } catch (Exception $e) {
        logError($e->getMessage());
        sendError(500, ISE);
    }
}

function checkAndPrepareParams(array $requiredParams, array $optionalParams): array
{
    $rawPayload = json_decode(file_get_contents("php://input"), true) ?? [];
    $data = [...$rawPayload, ...$_REQUEST];
    $params = [];

    foreach ($requiredParams as $value) {
        if (!array_key_exists($value, $data)) {
            throw new InvalidArgumentException("обязательного ключа $value нет в теле json"); // todo текст
        }
        $params[$value] = $data[$value];
    }

    foreach ($optionalParams as $value) {
        if (!array_key_exists($value, $data)) {
            continue;
        }
        $params[$value] = $data[$value];
    }


    return $params;
}

function logError(string $errMsg): void
{
    error_log(date("y:m:d h:i:s") . " " . $errMsg, 3, ERR_LOG_PATH);
}

function sendError(int $code, string $errMsg): void
{
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode(["success" => false, "error" => $errMsg]);
    exit();
}


function sendSuccess(int $code, mixed $jsonValues): void
{
    header('Content-Type: application/json');
    http_response_code($code);
    if ($jsonValues !== null) {
        echo json_encode([
            'success' => true,
            'rows' => $jsonValues
        ]);
    } else {
        echo json_encode([
            'success' => true
        ]);
    }
}

function extractQuery(): string
{
    $query = parse_url($_SERVER["REQUEST_URI"], PHP_URL_QUERY);
    $value = null;
    if (empty($query)) {
        if (str_contains($query, '&')) {
            throw new InvalidArgumentException ('несколько query параметров не поддерживются');
        }
        if (count(($queryExpl = explode('=', $query, 2))) !== 2) {
            throw new InvalidArgumentException('неправильный формат query параметра');
        }
        if ($queryExpl[0] !== ACCESS_FIELD) {
            throw new InvalidArgumentException('неправильное lhs значение query параметра');
        }
        $value = $queryExpl[1] ?? throw new InvalidArgumentException('пустое rhs значение query параметра');
    } else {
        return '';
    }
    return $value;
}

function checkMethod(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) { 
        throw new InvalidArgumentException ("ожидался метод $method, получен {$_SERVER["REQUEST_METHOD"]}");
    }
}

function dbQuery(string $sql, array $params): array  
{
    global $db;

    try {
        $sth = $db->prepare($sql);

        foreach ($params as $$p) {
            if (is_numeric($p)) {
                $sth->bindParam(":$p", $$p, PDO::PARAM_INT); 
            } else {
                $sth->bindParam(":$p", $$p); 
            }
        }
        if ($sth->execute() === false) {
            throw new Exception(print_r($sth->errorInfo(), true));
        }
    }

    return $sth->fetch(PDO::FETCH_ASSOC);
}
