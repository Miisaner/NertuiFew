<?php
declare(strict_types=1);

namespace App;
class RateLimter
{
    private int $limit;
    private int $interval;
    private array $requests = [];

    public function __construct(int $limit, int $interval) 
    {
        $this->limit = $limit;
        $this->interval = $interval;
    }

    public function allow(): bool
    {
        $now = time();
        $this->requests = array_filter(
            $this->requests,
            fn($timestamp) => ($now - $timestamp) < $this->interval
        );

        if (count($this->requests) < $this->limit) {
            $this->requests[] = $now;
            return true;
        }
        return false;
    }
}
$limiter = new RateLimter(3, 10);

for ($i = 1; $i <= 5; $i++) {
    $result = $limiter->allow() ? "Разрешен" : "Заблокирован";
    echo "Запрос $i: $result\n";
}
