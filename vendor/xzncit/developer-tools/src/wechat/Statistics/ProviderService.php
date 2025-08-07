<?php


namespace xzncit\wechat\Statistics;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['analysis']) && $app['analysis'] = function ($app) {
            return new Statistics($app);
        };
    }

}