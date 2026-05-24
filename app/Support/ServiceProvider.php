<?php

namespace NewsMuV2\Support;

use NewsMuV2\Kernel;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

abstract class ServiceProvider {
    /**
     * @var Kernel
     */
    protected $app;

    public function __construct( Kernel $app ) {
        $this->app = $app;
    }

    abstract public function register();

    public function boot() {
        // Optional for providers that need a second lifecycle step.
    }
}
