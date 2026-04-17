<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/../config/database.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/events.php';

function basePath(string $path = ''): string
{
    $root = dirname(__DIR__, 2);
    return $path === '' ? $root : $root . DIRECTORY_SEPARATOR . $path;
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require basePath('app/views/partials/header.php');
    require basePath('app/views/' . $view . '.php');
    require basePath('app/views/partials/footer.php');
}

function redirectTo(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function consumeFlash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $submitted = (string) ($_POST['_token'] ?? '');
    $stored = (string) ($_SESSION['csrf_token'] ?? '');

    abortIf($submitted === '' || $stored === '' || !hash_equals($stored, $submitted), 419, 'Invalid form token.');
}

function abortIf(bool $condition, int $statusCode = 400, string $message = 'The requested action could not be completed.'): void
{
    if (!$condition) {
        return;
    }

    http_response_code($statusCode);
    render('error', ['title' => 'Application Error', 'statusCode' => $statusCode, 'message' => $message]);
    exit;
}

function storeOldInput(array $input): void
{
    $_SESSION['old_input'] = $input;
}

function oldInput(array $fallback = []): array
{
    $old = $_SESSION['old_input'] ?? null;

    if ($old !== null) {
        unset($_SESSION['old_input']);
        return $old;
    }

    return $fallback;
}

function clearOldInput(): void
{
    unset($_SESSION['old_input']);
}

function formatDateTime(string $dateTime): string
{
    $timestamp = strtotime($dateTime);
    return $timestamp ? date('D, d M Y g:i A', $timestamp) : $dateTime;
}

function eventPayloadFromRequest(): array
{
    return [
        'title' => trim((string) ($_POST['title'] ?? '')),
        'category' => trim((string) ($_POST['category'] ?? '')),
        'location' => trim((string) ($_POST['location'] ?? '')),
        'capacity' => (int) ($_POST['capacity'] ?? 0),
        'start_datetime' => trim((string) ($_POST['start_datetime'] ?? '')),
        'end_datetime' => trim((string) ($_POST['end_datetime'] ?? '')),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'status' => trim((string) ($_POST['status'] ?? 'scheduled')),
    ];
}

function validateEventPayload(array $payload): array
{
    $errors = [];

    if ($payload['title'] === '' || $payload['category'] === '' || $payload['location'] === '' || $payload['description'] === '') {
        $errors[] = 'All event fields are required.';
    }

    if ($payload['capacity'] < 1) {
        $errors[] = 'Capacity must be at least 1.';
    }

    $start = strtotime($payload['start_datetime']);
    $end = strtotime($payload['end_datetime']);

    if (!$start || !$end) {
        $errors[] = 'Please provide valid start and end times.';
    } elseif ($end <= $start) {
        $errors[] = 'The end time must be later than the start time.';
    }

    if (!in_array($payload['status'], ['scheduled', 'open', 'closed', 'canceled'], true)) {
        $errors[] = 'Please choose a valid event status.';
    }

    return $errors;
}
