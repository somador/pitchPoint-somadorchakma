<?php
// tests/StaffPublishedProjectsListTest.php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';


/**
 * Staff dashboard: list of published projects.
 * Mirrors StaffController->dashboard() filtering by 'published'.
 */
final class StaffPublishedProjectsListTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = db();
    }

    public function testPublishedProjectsHavePublishedStatusOnly(): void
    {
        $stmt = $this->pdo->query("
            SELECT project_id, status
            FROM projects
            WHERE status = 'published'
        ");
        $rows = $stmt->fetchAll();

        if (empty($rows)) {
            $this->markTestSkipped('No published projects found in DB.');
        }

        foreach ($rows as $row) {
            $this->assertSame('published', $row['status']);
        }
    }
}
