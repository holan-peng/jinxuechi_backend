<?php

namespace xzncit\microapp\Security;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['security']) && $app['security'] = function ($app) {
            return new Security($app);
        };
    }

}