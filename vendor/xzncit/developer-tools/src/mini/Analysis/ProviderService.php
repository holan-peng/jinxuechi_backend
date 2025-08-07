<?php


namespace xzncit\mini\Analysis;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['analysis']) && $app['analysis'] = function ($app) {
            return new Analysis($app);
        };
    }

}