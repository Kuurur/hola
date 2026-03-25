<?php

function conexion(){

    $host = "host=postgresql://testcloud_qypy_user:ycBLM1RZ9evht9LfNoa1fTDCYEV7ONwZ@dpg-d71v6vffte5s73a9om40-a.oregon-postgres.render.com";
    $port = "port=5432";
    $dbname = "dbname=testcloud_qypy";
    $user = "user=testcloud_qypy_user";
    $password = "password=ycBLM1RZ9evht9LfNoa1fTDCYEV7ONwZ";

    $db = pg_connect("$host $port $dbname $user $password");

    return $db;
}

?>