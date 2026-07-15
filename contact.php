<?php
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim(strtolower($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');
        $message = trim($_POST['message'] ?? '');
        if ($fullName === '' || $email === '' || $message === '') {
            throw new RuntimeException('Please complete all required fields.');
        }
        $stmt = $pdo->prepare('INSERT INTO contact_messages (full_name, email, phone, message) VALUES (?, ?, ?, ?)');
        $stmt->execute([$fullName, $email, $phone, $message]);
        $_SESSION['success'] = 'Thank you. Your message has been received.';
        redirect('/index.php');
    } catch (Throwable $e) {
        $_SESSION['error'] = $e->getMessage();
        redirect('/index.php');
    }
}
redirect('/index.php');
