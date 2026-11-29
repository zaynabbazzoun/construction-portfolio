<?php
function getSection(PDO $pdo, string $section): array {
    $stmt = $pdo->prepare(
        'SELECT field_key, field_value FROM section_content WHERE section = ?'
    );
    $stmt->execute([$section]);
    return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}

function getItems(PDO $pdo, string $section): array {
    $stmt = $pdo->prepare(
        'SELECT * FROM section_items
         WHERE section = ? AND is_active = 1
         ORDER BY sort_order, id'
    );
    $stmt->execute([$section]);
    return $stmt->fetchAll();
}

function field(array $data, string $key, string $default = ''): string {
    return $data[$key] ?? $default;
}

function e(?string $text): string {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function getCategories(PDO $pdo): array {
    return $pdo->query(
        'SELECT id, name FROM project_categories ORDER BY sort_order, id'
    )->fetchAll();
}

function countProjects(PDO $pdo, int $categoryId = 0): int {
    $sql = 'SELECT COUNT(*) FROM projects WHERE is_active = 1';
    $params = [];
    if ($categoryId > 0) {
        $sql .= ' AND category_id = ?';
        $params[] = $categoryId;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function getProjects(PDO $pdo, int $categoryId = 0, int $limit = 6, int $offset = 0): array {
    $sql = 'SELECT p.*, c.name AS category
            FROM projects p
            JOIN project_categories c ON c.id = p.category_id
            WHERE p.is_active = 1';
    if ($categoryId > 0) {
        $sql .= ' AND p.category_id = :cat';
    }
    $sql .= ' ORDER BY p.sort_order, p.id LIMIT :limit OFFSET :offset';

    $stmt = $pdo->prepare($sql);
    if ($categoryId > 0) {
        $stmt->bindValue(':cat', $categoryId, PDO::PARAM_INT);
    }
    $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function projectUrl(int $category, int $page): string {
    return 'index.php?' . http_build_query(['category' => $category, 'page' => $page]) . '#projects';
}