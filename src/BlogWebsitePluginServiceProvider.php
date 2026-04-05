<?php

namespace FleetQ\WebsitePluginBlog;

use App\Providers\FleetPluginServiceProvider;
use FleetQ\PluginSdk\Contracts\FleetPlugin;

class BlogWebsitePluginServiceProvider extends FleetPluginServiceProvider
{
    protected function createPlugin(): FleetPlugin
    {
        return new BlogWebsitePlugin();
    }
}
