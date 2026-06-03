<?php

    spl_autoload_register(function($class){
        $class = str_replace("\\","/",$class);
        require_once "src/".$class.".php";
    });


    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
