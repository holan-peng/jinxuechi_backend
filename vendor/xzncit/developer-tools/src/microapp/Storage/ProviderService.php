<?php


namespace xzncit\microapp\Storage;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['storage']) && $app['storage'] = function ($app) {
            return new Storage($app);
        };
    }

}