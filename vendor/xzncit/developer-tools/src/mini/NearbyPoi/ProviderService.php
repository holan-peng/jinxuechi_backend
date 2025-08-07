<?php


namespace xzncit\mini\NearbyPoi;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['nearby_poi']) && $app['nearby_poi'] = function ($app) {
            return new NearbyPoi($app);
        };
    }

}