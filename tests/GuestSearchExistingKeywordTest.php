<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';

final class GuestSearchExistingKeywordTest extends TestCase
{
    public function testSearchReturnsResultsForExistingKeyword(): void
    {
        
        $keyword = 'Other';

        // This calls model search 
        $results = Project::getPublicProjects($keyword);

        $this->assertNotEmpty(
            $results,
            'Search returned no results. Update the keyword to match your DB.'
        );

        foreach ($results as $row) {
            $haystack = ($row['title'] ?? '') . ' ' . ($row['summary'] ?? '');
            $this->assertStringContainsStringIgnoringCase(
                $keyword,
                $haystack,
                'Row does not contain the keyword.'
            );
        }
    }
}

