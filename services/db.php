<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$host = "localhost";
$username_db = "root";
$password_db = '';
$database_name = "fullstack";
$mysqli = new mysqli($host, $username_db, $password_db, $database_name);
if ($mysqli->connect_errno) die("Gagal terhubung ke MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
