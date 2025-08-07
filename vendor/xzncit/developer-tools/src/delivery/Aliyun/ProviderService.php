<?php


namespace xzncit\delivery\Aliyun;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['aliyun']) && $app['aliyun'] = function ($app) {
            return new Aliyun($app);
        };
    }

}