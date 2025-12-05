<?php
// tests/GuestGetPublicByIdHiddenTest.php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';


/**
 * Guest: getPublicById should NOT return data for non-public / non-published projects.
 */
final class GuestGetPublicByIdHiddenTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = db();
    }

    public function testGetPublicByIdReturnsNullForHiddenProject(): void
    {
        $row = $this->pdo->query("
            SELECT project_id
            FROM projects
            WHERE status <> 'published'
               OR visibility <> 'public'
            ORDER BY project_id ASC
            LIMIT 1
        ")->fetch();

        if (!$row) {
            $this->markTestSkipped('No hidden project found (all are published+public).');
        }

        $id = (int)$row['project_id'];

        $project = Project::getPublicById($id);

        $this->assertNull($project);
    }
}
