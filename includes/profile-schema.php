<?php

declare(strict_types=1);

const LEARNOVA_LEARNING_CATEGORIES = ['Membaca', 'Berhitung', 'Menulis'];

function ensure_profile_columns(PDO $pdo): void {
    $columns = [
        'accessibility_preferences' => 'ALTER TABLE users ADD COLUMN accessibility_preferences JSON NULL',
        'learning_categories' => 'ALTER TABLE users ADD COLUMN learning_categories JSON NULL',
    ];
    foreach ($columns as $column => $sql) {
        $q = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='users' AND COLUMN_NAME=?");
        $q->execute([$column]);
        if ((int)$q->fetchColumn() === 0) $pdo->exec($sql);
    }
}


function clean_learning_categories($input): array {
    if (is_string($input)) $input = json_decode($input, true);
    if (!is_array($input)) return [];
    $wanted = array_map('strval', array_values($input));
    return array_values(array_filter(LEARNOVA_LEARNING_CATEGORIES, static fn($c) => in_array($c, $wanted, true)));
}

function learning_category_icon(string $category): string {
    return ['Membaca' => 'menu_book', 'Berhitung' => 'calculate', 'Menulis' => 'edit_note'][$category] ?? 'school';
}
