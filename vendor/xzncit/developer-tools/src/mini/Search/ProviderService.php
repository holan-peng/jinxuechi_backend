<?php


namespace xzncit\mini\Search;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['search']) && $app['search'] = function ($app) {
            return new Search($app);
        };
    }

}