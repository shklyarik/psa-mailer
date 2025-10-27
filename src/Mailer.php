<?php

namespace Psa\Mailer;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Mailer class
 * 
 * A simple mailer class that provides an interface to create MailBuilder instances
 * with pre-configured SMTP settings.
 */
class Mailer
{
    /**
     * Constructor to initialize the Mailer with SMTP configuration.
     *
     * @param string $host The SMTP server host
     * @param string $username The SMTP username
     * @param string $password The SMTP password
     * @param int $port The SMTP port (default 587)
     */
    public function __construct(
        private string $host,
        private string $username,
        private string $password,
        private int $port = 587,
    ) {
    }

    /**
     * Creates and returns a new MailBuilder instance with the configured SMTP settings.
     *
     * @return MailBuilder A new MailBuilder instance with the configured SMTP settings
     */
    public function build()
    {
        return new MailBuilder(
            host    : $this->host,
            username: $this->username,
            password: $this->password,
            port    : $this->port,
        );
    }
}
