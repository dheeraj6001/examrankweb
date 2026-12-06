<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Base controller. Core objects are available as $this->config, ->input, ->output, ->uri, ->router, ->load.
 */
#[AllowDynamicProperties]
class CI_Controller
{
    private static ?CI_Controller $instance = null;

    public CI_Config $config;
    public CI_Input $input;
    public CI_Output $output;
    public CI_URI $uri;
    public CI_Router $router;
    public CI_Loader $load;

    public function __construct()
    {
        self::$instance = $this;

        global $CFG, $URI, $RTR, $OUT, $IN;
        $this->config = $CFG;
        $this->uri = $URI;
        $this->router = $RTR;
        $this->output = $OUT;
        $this->input = $IN;

        $this->load = new CI_Loader($this);
        $this->load->initialize();
    }

    public static function get_instance(): ?CI_Controller
    {
        return self::$instance;
    }
}
