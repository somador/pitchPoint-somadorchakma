<?php
// tests/GuestPublicProjectsListTest.php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';


/**
 * Guest: view public projects on homepage.
 */
final class GuestPublicProjectsListTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = db();
    }

    public function testGuestSeesOnlyPublishedPublicProjects(): void
    {
        $projects = Project::getPublicProjects(); // no search

        $this->assertNotEmpty(
            $projects,
            'Expected at least one public, published project for guest homepage.'
        );

        $stmt = $this->pdo->prepare(
            "SELECT status, visibility FROM projects WHERE project_id = :id"
        );

        foreach ($projects as $p) {
            $this->assertArrayHasKey('project_id', $p);
            $this->assertNotEmpty($p['title'] ?? null, 'Title must not be empty');

            $stmt->execute([':id' => (int)$p['project_id']]);
            $row = $stmt->fetch();

            $this->assertSame('published', $row['status']);
            $this->assertSame('public', $row['visibility']);
        }
    }
}
