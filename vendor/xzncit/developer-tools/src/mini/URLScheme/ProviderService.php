<?php


namespace xzncit\mini\URLScheme;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['urlscheme']) && $app['urlscheme'] = function ($app) {
            return new URLScheme($app);
        };
    }

}