<?php

declare(strict_types=1);

namespace Newlandpe\ChostPulse\api;

class HeartbeatClient {
    
    private string $url;
    
    public function __construct(string $url) {
        $this->url = $url;
    }
    
    public function getUrl(): string {
        return $this->url;
    }
}
