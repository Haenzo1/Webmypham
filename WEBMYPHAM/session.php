<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name("WEBMYPHAM_FK");
    session_start();
}
