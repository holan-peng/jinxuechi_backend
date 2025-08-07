<?php


namespace xzncit\payment\Order;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['order']) && $app['order'] = function ($app) {
            return new Order($app);
        };
    }

}