<?php


namespace xzncit\microapp\Live;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['live']) && $app['live'] = function ($app) {
            return new Live($app);
        };
    }

}