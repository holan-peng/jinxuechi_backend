<?php

namespace xzncit\microapp\Subscribe;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['subscribe']) && $app['subscribe'] = function ($app) {
            return new Subscribe($app);
        };
    }

}