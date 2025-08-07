<?php


namespace xzncit\mini\UpdatableMessage;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['updatable_message']) && $app['updatable_message'] = function ($app) {
            return new UpdatableMessage($app);
        };
    }

}