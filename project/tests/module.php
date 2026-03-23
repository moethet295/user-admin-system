<?php

include("../vendor/autoload.php");

use Helpers\Auth;
use Helpers\HTTP;
use Libs\Database;
use Libs\Database\MySQL;
use Libs\Database\UsersTable;
use Faker\Factory as Faker;

Auth::check();
// HTTP::redirect();

$db = new MySQL;
$db->connect();

// $table = new UsersTable(new MySQL());
// $table->insert();

$faker = Faker::create();
echo $faker->name();