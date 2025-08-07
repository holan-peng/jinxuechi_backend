<?php


namespace xzncit\microapp\Payment;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['payment']) && $app['payment'] = function ($app) {
            return new Payment($app);
        };
    }

}