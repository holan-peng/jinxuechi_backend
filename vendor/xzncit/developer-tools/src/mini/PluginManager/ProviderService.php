<?php


namespace xzncit\mini\PluginManager;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['plugin_manager']) && $app['plugin_manager'] = function ($app) {
            return new PluginManager($app);
        };
    }

}