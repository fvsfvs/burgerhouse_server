<?php

session_start();
const BASE_URL = '/kit/';
const DB_HOST = 'localhost';
const DB_NAME = 'kit';
const DB_USER = 'root';
const DB_PASS = '';

include_once('model/db.php');
include_once('model/objects.php');
include_once('sys/auth.php');

include_once('controllers/auth.php');
include_once('controllers/objects.php');


