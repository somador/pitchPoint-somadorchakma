<?php
// tests/StaffGuestVisibilityAfterReviewTest.php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';


/**
 * Staff + Guest: after approve/reject, guest should see only approved projects.
 */
final class StaffGuestVisibilityAfterReviewTest extends TestCase
{
    private PDO $pdo;
    private array $oldStatuses = [];

    protected function setUp(): void
    {
        $this->pdo = db();
    }

    protected function tearDown(): void
    {
        if ($this->oldStatuses) {
            $stmt = $this->pdo->prepare("
                UPDATE projects SET status = :st WHERE project_id = :id
            ");
            foreach ($this->oldStatuses as $id => $status) {
                $stmt->execute([':st' => $status, ':id' => $id]);
            }
        }
    }

    private function pickProjectWithStatusNot(string $status): int
    {
        $row = $this->pdo->query("
            SELECT project_id, status
            FROM projects
            WHERE status <> '{$status}'
            ORDER BY project_id ASC
            LIMIT 1
        ")->fetch();

        if (!$row) {
            $this->markTestSkipped("No project with status <> {$status} found.");
        }

        $id = (int)$row['project_id'];
        $this->oldStatuses[$id] = $row['status'];
        return $id;
    }

    public function testGuestSeesApprovedButNotRejectedProject(): void
    {
        $staffId = 1; // adjust if needed

        $approveId = $this->pickProjectWithStatusNot('published');
        $rejectId  = $this->pickProjectWithStatusNot('archived');

        if ($approveId === $rejectId) {
            $this->markTestSkipped('Need two different projects for approve and reject.');
        }

        Project::review($approveId, $staffId, 'approved', 'Visible to guest');
        Project::review($rejectId, $staffId, 'rejected', 'Hidden from guest');

        $public = Project::getPublicProjects();
        $ids = array_map(static fn($p) => (int)$p['project_id'], $public);

        $this->assertContains($approveId, $ids, 'Approved project should be visible to guest.');
        $this->assertNotContains($rejectId, $ids, 'Rejected project should not appear to guest.');
    }
}
