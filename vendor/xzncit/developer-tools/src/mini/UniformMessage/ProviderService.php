<?php


namespace xzncit\mini\UniformMessage;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['uniform_message']) && $app['uniform_message'] = function ($app) {
            return new UniformMessage($app);
        };
    }

}