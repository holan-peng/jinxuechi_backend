<?php


namespace xzncit\wechat\Card\DeveloperMode;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['card_mode']) && $app['card_mode'] = function ($app) {
            return new DeveloperMode($app);
        };
    }

}