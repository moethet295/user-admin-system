<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;

$table = new UsersTable(new MySQL());
$id = $table->insert([
    "name" => "Bobby",
    "email" => "bobby@gmail.com",
    "phone" => "09241941991",
    "address" => "New York",
    "password" => "blah blah"
]);

echo $id;