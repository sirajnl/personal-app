<?php
// Clear OPcache
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "OPcache cleared successfully!<br>";
} else {
    echo "OPcache is not enabled.<br>";
}

// Clear realpath cache
clearstatcache(true);
echo "Realpath cache cleared!<br>";

echo "<br>Cache cleared. Please refresh your staff page.";
