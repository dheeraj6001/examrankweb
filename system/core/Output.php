<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

class CI_Output
{
    private string $body = '';
    private int $status = 200;
    private array $headers = [];
    private string $mime = 'text/html';

    public function set_status_header(int $code = 200): static
    {
        $this->status = $code;
        return $this;
    }

    public function set_header(string $header): static
    {
        $this->headers[] = $header;
        return $this;
    }

    public function set_content_type(string $mime, string $charset = 'UTF-8'): static
    {
        $this->mime = $mime . '; charset=' . $charset;
        return $this;
    }

    public function set_output(string $output): static
    {
        $this->body = $output;
        return $this;
    }

    public function append_output(string $output): static
    {
        $this->body .= $output;
        return $this;
    }

    public function get_output(): string
    {
        return $this->body;
    }

    public function set_json(mixed $data, int $status = 200): static
    {
        return $this->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }

    public function redirect(string $url, int $code = 302): never
    {
        if (! is_cli()) {
            header('Location: ' . $url, true, $code);
        }
        exit;
    }

    /** Send status, headers and body. */
    public function _display(): void
    {
        if (! is_cli()) {
            if (! headers_sent()) {
                http_response_code($this->status);
                header('Content-Type: ' . (str_contains($this->mime, 'charset') ? $this->mime : $this->mime . '; charset=UTF-8'));
                foreach ($this->headers as $h) {
                    header($h);
                }
            }
        }
        echo $this->body;
    }
}
