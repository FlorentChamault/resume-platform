<?php

require "../functions/db_connect.php";
require "../functions/auth.func.php";
require_login();

    $p = [
			'full_name' => $full_name,
            'title' => $title,
            'title2' => $title2,
            'title3' => $title3,
            'born_date' => $born_date,
            'introduction' => $introduction,
            'p_description' => $p_description,
            'news' => $news,
            'email' => $email,
            'phone' => $phone,
            'social_network1' => $social_network1,
            'social_network2' => $social_network2,
            'social_network3' => $social_network3
    ];

    $sql = "UPDATE experience SET (full_name,title,title2,title3,born_date,introduction,p_description,news,email,phone,social_network1,social_network2,social_network3) VALUES(:full_name,:title,:title2,:title3,:born_date,:introduction,:p_description,:news,:email,:phone,:social_network1,:social_network2,:social_network3) WHERE `full_name` = $id";
    $req = $db->prepare($sql);
    $req->execute($p);

