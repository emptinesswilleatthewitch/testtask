<?php

require_once dirname(__DIR__) . "/../include.php";

$pgQueryStr = file_get_contents(dirname(__DIR__) . "/../sql/script.sql");

pg_query($dbconn, $pgQueryStr);
    

