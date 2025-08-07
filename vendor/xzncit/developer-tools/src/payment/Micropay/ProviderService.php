<?php


namespace xzncit\payment\Micropay;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['micropay']) && $app['micropay'] = function ($app) {
            return new Micropay($app);
        };
    }

}