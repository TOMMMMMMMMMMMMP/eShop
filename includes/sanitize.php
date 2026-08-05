<?php

/**
 * Sanitize a string input — trim + strip tags + htmlspecialchars.
 */
function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate a positive float (price).
 */
function validatePrice(mixed $value): bool {
    return is_numeric($value) && floatval($value) > 0;
}

/**
 * Validate a non-negative integer (stock, quantity).
 */
function validateInt(mixed $value): bool {
    return is_numeric($value) && intval($value) >= 0;
}

/**
 * Validate an email address.
 */
function validateEmail(string $email): bool {
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Redirect with an error message stored in session.
 */
function redirectWithError(string $url, string $message): never {
    $_SESSION['error'] = $message;
    header("Location: $url");
    exit;
}

/**
 * Redirect with a success message stored in session.
 */
function redirectWithSuccess(string $url, string $message): never {
    $_SESSION['success'] = $message;
    header("Location: $url");
    exit;
}
