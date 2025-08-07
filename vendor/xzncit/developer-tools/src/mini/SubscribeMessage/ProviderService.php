<?php


namespace xzncit\mini\SubscribeMessage;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['subscribe_message']) && $app['subscribe_message'] = function ($app) {
            return new SubscribeMessage($app);
        };
    }

}