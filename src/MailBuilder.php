<?php

namespace Psa\Mailer;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * MailBuilder class
 * 
 * A fluent interface class for building and sending emails using PHPMailer.
 * Provides methods to set email properties and send emails with a fluent API.
 */
class MailBuilder
{
    private PHPMailer $mail;

    /**
     * Constructor to initialize the MailBuilder with SMTP configuration.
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
    )
    {
        $this->mail = new PHPMailer(true);

        $this->mail->isSMTP();
        $this->mail->Host       = $this->host;
        $this->mail->SMTPAuth   = true;
        $this->mail->Username   = $this->username;
        $this->mail->Password   = $this->password;
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port       = $this->port;
        $this->mail->CharSet    = 'UTF-8';
        $this->mail->Encoding   = 'base64';
        $this->mail->isHTML(true);
    }

    /**
     * Set the sender of the email.
     *
     * @param string $address The sender's email address
     * @param string $name The sender's name (optional)
     * @return self Returns this instance for method chaining
     */
    public function from(string $address, string $name = ''): self
    {
        $this->mail->setFrom($address, $name);
        return $this;
    }

    /**
     * Add a recipient to the email.
     *
     * @param string $address The recipient's email address
     * @param string $name The recipient's name (optional)
     * @return self Returns this instance for method chaining
     */
    public function to(string $address, string $name = ''): self
    {
        $this->mail->addAddress($address, $name);
        return $this;
    }

    /**
     * Add a CC recipient to the email.
     *
     * @param string $address The CC recipient's email address
     * @return self Returns this instance for method chaining
     */
    public function cc(string $address): self
    {
        $this->mail->addCC($address);
        return $this;
    }

    /**
     * Add a BCC recipient to the email.
     *
     * @param string $address The BCC recipient's email address
     * @return self Returns this instance for method chaining
     */
    public function bcc(string $address): self
    {
        $this->mail->addBCC($address);
        return $this;
    }

    /**
     * Set the subject of the email.
     *
     * @param string $subject The email subject
     * @return self Returns this instance for method chaining
     */
    public function subject(string $subject): self
    {
        $this->mail->Subject = $subject;
        return $this;
    }

    /**
     * Set the body of the email.
     *
     * @param string $html The HTML content of the email
     * @param string|null $alt The plain text alternative content (optional)
     * @return self Returns this instance for method chaining
     */
    public function body(string $html, ?string $alt = null): self
    {
        $this->mail->Body = $html;
        if ($alt) {
            $this->mail->AltBody = $alt;
        }
        return $this;
    }

    /**
     * Attach a file to the email.
     *
     * @param string $filePath The path to the file to attach
     * @param string|null $name The name to give the attached file (optional)
     * @return self Returns this instance for method chaining
     */
    public function attach(string $filePath, ?string $name = null): self
    {
        $this->mail->addAttachment($filePath, $name);
        return $this;
    }

    /**
     * Add a reply-to address to the email.
     *
     * @param string $address The reply-to email address
     * @param string $name The reply-to name (optional)
     * @return self Returns this instance for method chaining
     */
    public function replyTo(string $address, string $name = ''): self
    {
        $this->mail->addReplyTo($address, $name);
        return $this;
    }

    /**
     * Set the return path (bounce) address for the email.
     *
     * @param string $address The return path email address
     * @return self Returns this instance for method chaining
     */
    public function returnPath(string $address)
    {
        $this->mail->Sender = $address;
        return $this;
    }

    /**
     * Set the X-Mailer header for the email.
     *
     * @param string $name The X-Mailer header value
     * @return self Returns this instance for method chaining
     */
    public function xMailer(string $name)
    {
        $this->mail->XMailer = $name;
        return $this;
    }

    /**
     * Get the underlying PHPMailer instance.
     *
     * @return PHPMailer The PHPMailer instance
     */
    public function mailer(): PHPMailer
    {
        return $this->mail;
    }

    /**
     * Send the email.
     *
     * @return bool True if the email was sent successfully, false otherwise
     */
    public function send(): bool
    {
        try {
            return $this->mail->send();
        } catch (Exception $e) {
            return false;
        }
    }
}