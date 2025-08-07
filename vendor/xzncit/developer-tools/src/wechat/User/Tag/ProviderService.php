<?php


namespace xzncit\wechat\User\Tag;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['user_tag']) && $app['user_tag'] = function ($app) {
            return new Tag($app);
        };
    }

}