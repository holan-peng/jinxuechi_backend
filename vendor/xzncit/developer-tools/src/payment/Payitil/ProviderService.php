<?php


namespace xzncit\payment\Payitil;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['payitil']) && $app['payitil'] = function ($app) {
            return new Payitil($app);
        };
    }

}