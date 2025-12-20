<?php
/* @var PDO $pdo */
include "db.php";

switch ($_POST['action']) {
    case "member":
        foreach ($_POST['members'] as $member) {
            $pdo->prepare("DELETE FROM `members` WHERE `id` = '{$member['id']}'")->execute();
        }
        break;
    case "delete":
        $pdo->query("");
        break;
}