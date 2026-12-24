<?php

require_once dirname(__DIR__) . '/Core/Database.php';

try {

    $db = Database::connect();

    echo "Database Connection Successful! <br>";

    $tables = $db->query("SHOW TABLES")->fetchAll();

    echo "Tables Found: " . count($tables) . "<br>";

    $categories = $db->query("SELECT * FROM categories")->fetchAll();

    echo "Categories Found: " . count($categories) . "<br>";

    foreach ($categories as $category) {
        echo $category['name'] . "<br>";
    }

} catch (PDOException $e) {

    echo "Error: " . $e->getMessage();

}