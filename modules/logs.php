<?php
function write_log(PDO $pdo, string $action, string $user, string $description): void
{
    $statement = $pdo->prepare(
        'INSERT INTO logs (action, user, description) VALUES (:action, :user, :description)'
    );
    $statement->execute([
        'action' => $action,
        'user' => $user,
        'description' => $description,
    ]);
}

function current_log_user(): string
{
    if (function_exists('current_user')) {
        $user = current_user();
        if ($user) {
            return $user['name'] . ' (' . $user['role'] . ')';
        }
    }

    return 'public';
}

function get_recent_logs(PDO $pdo): array
{
    $statement = $pdo->query(
        'SELECT id, action, user, description, created_at
         FROM logs
         ORDER BY created_at DESC, id DESC
         LIMIT 50'
    );

    return $statement->fetchAll();
}
