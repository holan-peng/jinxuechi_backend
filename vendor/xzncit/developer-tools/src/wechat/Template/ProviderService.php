<?php


namespace xzncit\wechat\Template;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['template']) && $app['template'] = function ($app) {
            return new Template($app);
        };
    }

}