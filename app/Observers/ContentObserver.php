<?php

namespace App\Observers;

use App\Models\SiteSetting;
use App\Services\SitemapService;

/**
 * Flushes cached sitemap and settings whenever public content changes.
 */
class ContentObserver
{
    public function saved(): void
    {
        $this->flush();
    }

    public function deleted(): void
    {
        $this->flush();
    }

    private function flush(): void
    {
        SitemapService::flush();
        SiteSetting::flushCache();
    }
}
