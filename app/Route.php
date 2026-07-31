<?php

class Route
{
    public string $method;
    public string $uri;
    public array $action;
    public ?string $middleware = null;

    public function __construct(string $method, string $uri, array $action)
    {
        $this->method = strtoupper($method);
        $this->uri = $uri;
        $this->action = $action;
    }

    public function middleware(string $middleware): self
    {
        $this->middleware = $middleware;

        return $this;
    }
}