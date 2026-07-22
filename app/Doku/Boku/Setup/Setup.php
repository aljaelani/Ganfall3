<?php

namespace Doku\Boku\Setup;

class Setup
{
    public static string $clientId = '';

    public static string $secretKey = '';

    public static string $environment = 'SANDBOX';

    /**
     * Set DOKU Client ID.
     */
    public function setClientId(string $clientId): self
    {
        self::$clientId = $clientId;

        return $this;
    }

    /**
     * Set DOKU Secret Key.
     */
    public function setSecretKey(string $secretKey): self
    {
        self::$secretKey = $secretKey;

        return $this;
    }

    /**
     * Set DOKU Environment (SANDBOX or PRODUCTION).
     */
    public function setEnvironment(string $environment): self
    {
        self::$environment = $environment;

        return $this;
    }
}
