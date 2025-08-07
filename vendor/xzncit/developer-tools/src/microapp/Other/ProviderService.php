<?php

namespace xzncit\microapp\Other;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['other']) && $app['other'] = function ($app) {
            return new Other($app);
        };
    }

}