<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Services\SeoService;
use Illuminate\View\View;

class PolicyController extends Controller
{
    public function privacy(SeoService $seo): View
    {
        $seo->title('Политика за поверителност')
            ->description('Как Decorron събира, използва и защитава личните данни, изпратени чрез формата за запитване и при комуникация с нас.')
            ->breadcrumbs([['name' => 'Политика за поверителност', 'url' => route('policy.privacy')]]);

        return view('pages.policy', [
            'heading' => 'Политика за поверителност',
            'content' => SiteSetting::current()->privacy_policy,
        ]);
    }

    public function cookies(SeoService $seo): View
    {
        $seo->title('Политика за бисквитки')
            ->description('Какви бисквитки използва сайтът на Decorron, за какво служат и как можете да управлявате съгласието си за тях.')
            ->breadcrumbs([['name' => 'Политика за бисквитки', 'url' => route('policy.cookies')]]);

        return view('pages.policy', [
            'heading' => 'Политика за бисквитки',
            'content' => SiteSetting::current()->cookie_policy,
        ]);
    }
}
