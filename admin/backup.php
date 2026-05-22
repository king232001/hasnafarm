<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/auth.php';
require_once __DIR__ . '/../modules/logs.php';

require_role(['admin']);

function sql_value(mixed $value): string
{
    if ($value === null) {
        return 'NULL';
    }

    return "'" . str_replace(["\\", "'"], ["\\\\", "\\'"], (string) $value) . "'";
}

$tables = ['users', 'services', 'reservations', 'cash_register', 'logs'];

try {
    $pdo = get_database_connection();
    $filename = 'hasna_farm_backup_' . date('Ymd_His') . '.sql';

    header('Content-Type: application/sql; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    echo "-- HASNA FARM backup\n";
    echo "-- Généré le " . date('Y-m-d H:i:s') . "\n\n";
    echo "SET FOREIGN_KEY_CHECKS=0;\n\n";

    foreach ($tables as $table) {
        $rows = $pdo->query('SELECT * FROM `' . $table . '`')->fetchAll(PDO::FETCH_ASSOC);
        echo "-- Table `$table`\n";
        echo "TRUNCATE TABLE `$table`;\n";

        foreach ($rows as $row) {
            $columns = array_map(fn($column) => '`' . str_replace('`', '``', $column) . '`', array_keys($row));
            $values = array_map('sql_value', array_values($row));
            echo 'INSERT INTO `' . $table . '` (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $values) . ");\n";
        }

        echo "\n";
    }

    echo "SET FOREIGN_KEY_CHECKS=1;\n";
    write_log($pdo, 'database_backup_downloaded', current_log_user(), 'Sauvegarde SQL téléchargée depuis l’administration.');
} catch (Throwable $exception) {
    http_response_code(500);
    echo 'Impossible de générer la sauvegarde.';
}
