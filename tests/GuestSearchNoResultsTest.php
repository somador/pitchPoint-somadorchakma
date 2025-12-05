<?php
// tests/GuestSearchNoResultsTest.php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';


/**
 * Guest: search by a keyword that should return no projects.
 */
final class GuestSearchNoResultsTest extends TestCase
{
    public function testSearchWithNonExistingKeywordReturnsEmptyList(): void
    {
        $keyword = 'ID=10';

        $results = Project::getPublicProjects($keyword);

        $this->assertIsArray($results);
        $this->assertCount(
            0,
            $results,
            'Expected 0 results for a non-existing keyword.'
        );
    }
}
