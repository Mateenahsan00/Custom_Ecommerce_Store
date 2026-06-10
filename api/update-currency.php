<?php
session_start();
if (isset($_POST['currency'])) {
    $_SESSION['currency'] = $_POST['currency'];
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>
