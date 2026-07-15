<?php

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

function formatCurrency(float $amount): string {
    return '৳' . number_format($amount, 2);
}

function generateOrderNumber(): string {
    return 'AAM-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function uploadFile(array $file, string $targetDir, ?string $existingFile = null): ?string {
    if (!isset($file['tmp_name']) || !$file['tmp_name']) {
        return $existingFile;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return $existingFile;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed, true)) {
        throw new InvalidArgumentException('Only JPG, PNG, and WEBP images are allowed.');
    }

    if ($file['size'] > 2_000_000) {
        throw new InvalidArgumentException('File size must be less than 2MB.');
    }

    $filename = uniqid('img_', true) . '.' . $extension;
    $destination = rtrim($targetDir, '/') . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Failed to save uploaded file.');
    }

    if ($existingFile && file_exists($existingFile)) {
        @unlink($existingFile);
    }

    return $destination;
}

function getCartCount(array $cart): int {
    return array_sum(array_column($cart, 'quantity'));
}
