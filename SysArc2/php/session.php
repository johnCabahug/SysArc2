<?php
// Shared session starter — safe to include multiple times
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
