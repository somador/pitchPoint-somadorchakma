<?php
// tests/StaffApproveReviewTest.php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';


/**
 * Staff: approve a project using Project::review().
 */
final class StaffApproveReviewTest extends TestCase
{
    private PDO $pdo;
    private ?int $projectId = null;
    private ?string $oldStatus = null;

    protected function setUp(): void
    {
        $this->pdo = db();

        $row = $this->pdo->query("
            SELECT project_id, status
            FROM projects
            WHERE status <> 'published'
            ORDER BY project_id ASC
            LIMIT 1
        ")->fetch();

        if (!$row) {
            $this->markTestSkipped('No non-published project found to test approval.');
        }

        $this->projectId = (int)$row['project_id'];
        $this->oldStatus = $row['status'];
    }

    protected function tearDown(): void
    {
        if ($this->projectId !== null && $this->oldStatus !== null) {
            $stmt = $this->pdo->prepare("
                UPDATE projects SET status = :st WHERE project_id = :id
            ");
            $stmt->execute([
                ':st' => $this->oldStatus,
                ':id' => $this->projectId,
            ]);
        }
    }

    public function testApproveSetsStatusPublishedAndCreatesReviewRow(): void
    {
        $staffId = 1; // adjust if needed
        $comment = 'Unit test approve';

        Project::review($this->projectId, $staffId, 'approved', $comment);

        $row = $this->pdo->query("
            SELECT status FROM projects WHERE project_id = {$this->projectId}
        ")->fetch();
        $this->assertSame('published', $row['status']);

        $stmt = $this->pdo->prepare("
            SELECT decision, comments
            FROM project_reviews
            WHERE project_id = :pid
            ORDER BY review_id DESC
            LIMIT 1
        ");
        $stmt->execute([':pid' => $this->projectId]);
        $review = $stmt->fetch();

        $this->assertNotFalse($review);
        $this->assertSame('approved', $review['decision']);
        $this->assertSame($comment, $review['comments']);
    }
}
