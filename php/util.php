<?php
// php/util.php - Redis client + helper functions
// IMPORTANT: This file purposefully does NOT use PHP sessions (no session_start).
require_once __DIR__ . '/config.php';

$redis = null;

// Use Predis if installed via Composer
if (class_exists('\\Predis\\Client')) {
    $redis = new Predis\Client([
        'scheme' => 'tcp',
        'host'   => '127.0.0.1',
        'port'   => 6379,
    ]);
} else {
    // FALLBACK for local testing only (file-based tokens) - NOT for production
    $redis = new class {
        private $dir;
        public function __construct() {
            $this->dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'php_session_fallback';
            if (!is_dir($this->dir)) mkdir($this->dir, 0777, true);
        }
        public function setex($key,$ttl,$value) {
            $path = $this->dir . DIRECTORY_SEPARATOR . md5($key);
            file_put_contents($path, $value . '|' . (time()+$ttl));
            return true;
        }
        public function get($key) {
            $path = $this->dir . DIRECTORY_SEPARATOR . md5($key);
            if (!file_exists($path)) return null;
            $content = file_get_contents($path);
            $parts = explode('|', $content);
            if (count($parts) < 2) return null;
            list($val,$expire) = $parts;
            if (time() > (int)$expire) { @unlink($path); return null; }
            return $val;
        }
        public function del($arr) {
            foreach($arr as $k) { $p = $this->dir . DIRECTORY_SEPARATOR . md5($k); if (file_exists($p)) @unlink($p); }
            return true;
        }
        public function expire($key,$t) { return true; }
    };
}

// helper functions
function createSessionToken($redis, $userId, $ttl = 3600) {
    $token = bin2hex(random_bytes(32));
    $key = "session:$token";
    $redis->setex($key, $ttl, $userId);
    return $token;
}

function getUserIdFromToken($redis, $token) {
    if (!$token) return null;
    $key = "session:$token";
    return $redis->get($key);
}

function destroyToken($redis, $token) {
    if (!$token) return;
    $key = "session:$token";
    $redis->del([$key]);
}
