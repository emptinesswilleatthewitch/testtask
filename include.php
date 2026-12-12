<?php

define('PGSQL_CRED_FILEPATH', __DIR__ . '/credentials/pgsql.txt');
define('ERR_LOG_PATH', __DIR__ . '/logs/log_api_errors.txt');
define('INTERNAL_SERVER_ERROR', 'внутренняя ошибка сервера');
define('ACCESS_FIELD', 'id');

$db = null;
dbConnect();

/*
 * Подключение к БД
 *
 * @throws Exception - ошибка при подключении к БД
 *
 * @return void
 */


function dbConnect(): void
{
    global $db;

    try {
        if (($fd = fopen(PGSQL_CRED_FILEPATH, 'r')) === false) {
            throw new Exception('не удалось открыть credentials/pgsql.txt');
        }
        if (($credentials = fread($fd, filesize(PGSQL_CRED_FILEPATH))) === false) {
            throw new Exception('не удалось прочитать файл credentials/pgsql.txt');
        }
        fclose($fd);
        $credentialsExpl = explode(' ', $credentials);

        $host = $credentialsExpl[0];
        $dbname = $credentialsExpl[1];
        $user = explode('=', $credentialsExpl[2])[1];
        $password = explode('=', $credentialsExpl[3])[1];

        $hostAndDBName = sprintf('pgsql:%s;%s', $host, $dbname);

        $db = new PDO($hostAndDBName, $user, $password);
    } catch (Exception $e) {
        logError($e->getMessage());
        sendError(500, INTERNAL_SERVER_ERROR);
    }
}

/*
 * Проверяет и подгатавливает параметры для extract()
 *
 * @param array $requiredParams - обязательные параметры
 * @param array $optionalParams - опциональные параметры
 *
 * @throws InvalidArgumentException - неправильный json 
 *
 * @return array - полученные параметры
 */

function checkAndPrepareParams(array $requiredParams, array $optionalParams): array
{
    $data = json_decode(file_get_contents("php://input"), true) ?? [];
    $params = [];

    foreach ($requiredParams as $value) {
        if (!array_key_exists($value, $data)) {
            throw new InvalidArgumentException('обязательного ключа $value нет в теле json');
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

/*
 * Логирует ошибку в файл
 *
 * @param string $errMsg - сообщение об ошибке
 *
 * @return void 
 */

function logError(string $errMsg): void
{
    error_log(date("y:m:d h:i:s") . " " . $errMsg, 3, ERR_LOG_PATH);
}

/*
 * Отправляет HTTP код и строку с ошибкой
 *
 * @param int $code - HTTP код
 * @param string $errMsg - сообщение об ошибке
 *
 * @return void 
 */

function sendError(int $code, string $errMsg): void
{
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode(['success' => false, 'error' => $errMsg]);
    exit();
}

/*
 * Отправляет HTTP код и значение, полученное от БД
 *
 * @param int $code - HTTP код
 * @param mixed $jsonValues - полученное от БД json
 *
 * @return void 
 */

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

/*
 * Экстрактит query параметр
 *
 * @return string - query параметр  
 *
 * @throws InvalidArgumentException - ошибка в query параметре
 */

function extractQuery(): string
{
     try {
         if (count($_GET) !== 1) {
             throw new InvalidArgumentException("несколько query параметров не поддерживются");
         }

         if (array_keys($_GET)[0] !== ACCESS_FIELD) {
             throw new InvalidArgumentException("неверный lhs query параметр");
         }

         if ($_GET[ACCESS_FIELD] === '') {
             throw new InvalidArgumentException("пустой query параметр");
         }

         return $_GET[ACCESS_FIELD]; 
     } catch (InvalidArgumentException $exception) {
         $err = $exception->getMessage();
         logError($err);
         sendError(400, $err);
     } catch(Exception $exception) {
         logError($exception->getMessage());
         sendError(500, INTERNAL_SERVER_ERROR);
     }
}

/*
 * Проверяет на валидность пришедший с запроса HTTP метод
 *
 * @param string $method - ожидаемый HTTP метод
 *
 * @return void 
 *
 * @throws InvalidArgumentException - неправильный HTTP метод
 */

function checkMethod(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) { 
        throw new InvalidArgumentException ("ожидался метод $method, получен {$_SERVER["REQUEST_METHOD"]}");
    }
}

/*
 * Выполняет SQL запрос с заданными параметрами
 *
 * @param string $sql - строка с SQL запросом
 * @param array $params - параметры для запроса
 *
 * @return $sth->fetch(PDO::FETCH_ASSOC) - результат запроса
 *
 * @throws Exception - ошибка в работе БД
 */

function dbQuery(array $params, string $sql): array  
{
    global $db;

    try {
        $sth = $db->prepare($sql);
        var_dump($params);

        foreach ($params as $name => $p) {
            if (is_numeric($p)) {
                $sth->bindValue(":$name", $p, PDO::PARAM_INT); 
            } else {
                $sth->bindValue(":$name", $p, PDO::PARAM_STR); 
            }
        }

        if ($sth->execute() === false) {
            throw new Exception(print_r($sth->errorInfo(), true));
        }

        return $sth->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $exception) {
        $errMsg = $exception->getMessage();
        logError($errMsg);
        sendError(500, $errMsg);
    }
}
