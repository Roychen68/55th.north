<?php
/* @var PDO $pdo*/
include "db.php";

switch ($_POST['action']) {
    case "memberDelete":
        $results = $pdo->query("SELECT * FROM `members` WHERE `serial` LIKE '%{$_POST['value']}%' OR `company` LIKE '%{$_POST['value']}%'")->fetchAll();
        echo json_encode($results);
        break;
    case "member":
        $results = $pdo->query("SELECT * FROM `members` ORDER BY `serial` {$_POST['sort']}")->fetchAll();
        echo json_encode($results);
        break;
    case "product":
        $results = $pdo->query("SELECT * FROM `product`")->fetchAll();
        echo json_encode($results);
        break;
}