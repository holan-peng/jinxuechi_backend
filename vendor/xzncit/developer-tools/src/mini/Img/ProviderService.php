<?php


namespace xzncit\mini\Img;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['img']) && $app['img'] = function ($app) {
            return new Security($app);
        };
    }

}