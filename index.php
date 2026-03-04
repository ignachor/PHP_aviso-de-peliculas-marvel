<?php
require_once "sections/consts.php";
require_once "functions.php"; 
$data = get_data(API_URL);
$until_message = get_until_day($data["days_until"]);
render_template("head", array_merge($data,
    ["until_message" => $until_message]
));
render_template("main", $data);
?>


