<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../templates/helpers.php';
Auth::logout(); set_flash('success','Logged out.'); redirect('index.php');
