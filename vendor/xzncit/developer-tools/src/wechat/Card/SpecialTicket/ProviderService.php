<?php


namespace xzncit\wechat\Card\SpecialTicket;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['card_special_ticket']) && $app['card_special_ticket'] = function ($app) {
            return new SpecialTicket($app);
        };
    }

}