<?php

namespace Config;

use Myth\Auth\Config\Auth as MythAuthConfig;

class Auth extends MythAuthConfig
{
    /**
     * Allow users who register via /register to activate immediately without SMTP.
     * Set REQUIRE_EMAIL_ACTIVATION=true in environment variables to require email confirmation.
     *
     * @var string|null
     */
    public $requireActivation = null;

    public function __construct()
    {
        parent::__construct();

        if (filter_var(getenv('REQUIRE_EMAIL_ACTIVATION') ?: false, FILTER_VALIDATE_BOOLEAN)) {
            $this->requireActivation = 'Myth\Auth\Authentication\Activators\EmailActivator';
        }
    }
}
