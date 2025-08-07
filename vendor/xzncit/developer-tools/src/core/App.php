<?php


namespace xzncit\core;

use xzncit\core\Service;

class App {

    protected $app;

    public function __construct(Service $app){
        $this->app = $app;
    }

}