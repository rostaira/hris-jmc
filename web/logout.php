<?php
require '../yii-init.php';

session_name('halamankepegawaian');
session_start();

session_unset();
session_destroy();

header('Location:index.php');
exit();
