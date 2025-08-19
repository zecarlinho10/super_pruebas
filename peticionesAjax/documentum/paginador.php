<?php
session_start();
if (!$_SESSION['dependencia']) header ("Location: ../../cerrar_session.php");

include_once '../mainAjax.php';