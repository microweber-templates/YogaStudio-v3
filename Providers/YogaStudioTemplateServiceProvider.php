<?php

namespace Templates\YogaStudio\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class YogaStudioTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'YogaStudio';

    protected string $moduleNameLower = 'yogastudio';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
