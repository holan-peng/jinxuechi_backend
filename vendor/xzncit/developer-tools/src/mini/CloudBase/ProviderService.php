<?php


namespace xzncit\mini\CloudBase;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['cloudbase']) && $app['cloudbase'] = function ($app) {
            return new CloudBase($app);
        };
    }

}