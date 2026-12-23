<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SpaceflightNewsSDK\Collections\PaginatedReportListResults;

final class PaginatedReportList extends DTO
{
    #[Required]
    public int $count;

    public ?string $next;

    public ?string $previous;

    #[Required]
    public PaginatedReportListResults $results;
}
