<?php
/* @var PDO $pdo */
include "db.php";

switch ($_POST['action']) {
    case "member":
        foreach ($_POST['members'] as $member) {
            $pdo->prepare("UPDATE `members` SET `status`='{$_POST['status']}' WHERE `id` = '{$member['id']}'")->execute();
        }
        break;
}