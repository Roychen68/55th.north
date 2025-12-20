<?php
/* @var PDO $pdo */
include "db.php";

switch ($_POST['action']) {
    case "member":
        $exist = $pdo->query("SELECT * FROM `members` WHERE `serial` = '{$_POST['form']['serial']}'")->fetchColumn();
        if ($exist > 0) {
            echo "公司已存在";
        } else {
            $stmt = $pdo->prepare("INSERT INTO `members`(`serial`, `company`, `phone`, `mail`, `name`, `status`) VALUES (:serial, :company, :phone, :mail, :name, :status)");
            $stmt->execute([
                "serial" => $_POST['form']['serial'],
                "company" => $_POST['form']['company'],
                "phone" => "{$_POST['form']['phone']}",
                "mail" => $_POST['form']['mail'],
                "name" => $_POST['form']['name'],
                "status" => "正常",
            ]);
            echo "新增成功";
        }
        break;
    case "product":
        $tmp = file_get_contents($_FILES['file']['tmp_name']);
        $file = base64_encode($tmp);
        $stmt = $pdo->prepare("INSERT INTO `product`(`nameCh`, `nameEn`, `gtin`, `describeCh`, `describeEn`, `file`, `status`) VALUES (:nameCh,:nameEn,:gtin,:describeCh,:describeEn,:file,:status)");
        $stmt->execute([
            "nameCh" => $_POST['nameCh'],
            "nameEn" => $_POST['nameEn'],
            "gtin" => $_POST['gtin'],
            "describeCh" => $_POST['describeCh'],
            "describeEn" => $_POST['describeEn'],
            "file" => "data:image/png;base64,$file",
            "status" => $_POST['visibility'],
        ]);
        echo "新增成功";
        break;
}