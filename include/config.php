<?php
ob_start();
session_start();
//set_error_handler('warning_handler', E_WARNING);
//error_reporting(1);
class lib
{


    // var $db_server 	= "";
    // var $db_user	= "";
    // var $db_password= "";
    // var $db_name	= "";

    function con()
    {

        $db_name = "ddumc2";
        $db_server = "localhost";
        $db_user = "root";
        $db_password = "";

        $con = mysqli_connect($db_server, $db_user, $db_password, $db_name);
        mysqli_set_charset($con, 'utf8');
        if (mysqli_connect_errno()) {

            printf("Connect failed: %s\n", mysqli_connect_error());
            exit();
        }

        return $con;
    }
}



$config['front_url'] = '#';
include("functions.php");
