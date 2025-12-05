<?php
// tests/GuestGetPublicByIdVisibleTest.php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';


/**
 * Guest: getPublicById should return data for a published and  public project.
 */
final class GuestGetPublicByIdVisibleTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = db();
    }

    public function testGetPublicByIdReturnsRowForPublishedPublicProject(): void
    {
        $row = $this->pdo->query("
            SELECT project_id
            FROM projects
            WHERE status = 'published' AND visibility = 'public'
            ORDER BY project_id ASC
            LIMIT 1
        ")->fetch();

        if (!$row) {
            $this->markTestSkipped('No published+public project found.');
        }

        $id = (int)$row['project_id'];

        $project = Project::getPublicById($id);

        $this->assertNotNull($project);
        $this->assertSame($id, (int)$project['project_id']);
        $this->assertNotEmpty($project['title'] ?? null);
    }
}
