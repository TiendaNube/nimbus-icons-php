<?php
// Run: php tests/IconTest.php
require __DIR__ . '/../src/NimbusIcons/Icon.php';

use Nimbus\Icon;

$failures = 0;
function check(string $label, bool $ok) {
    global $failures;
    if (!$ok) { $failures++; }
    echo ($ok ? 'PASS ' : 'FAIL ') . $label . PHP_EOL;
}
function throws(callable $fn): bool {
    try { $fn(); } catch (InvalidArgumentException $e) { return true; }
    return false;
}

// Valid usage keeps working
$svg = Icon::get('home', 40, '#000000');
check('renders icon with size and fill', strpos($svg, '<svg fill="#000000"') === 0 && strpos($svg, 'width="40"') !== false);
check('default color is currentColor', strpos(Icon::get('home'), 'fill="currentColor"') !== false);
foreach (['red', 'Red', 'rebeccapurple', 'inherit', 'transparent', 'none', 'currentcolor', '#fff', '#ffff', '#a1b2c3', '#A1B2C3D4'] as $c) {
    check("accepts color $c", strpos(Icon::get('home', 16, $c), 'fill="' . $c . '"') !== false);
}
check('renders lowercase icon file', Icon::get('pix') !== '');
// Files are lowercase, so on case-sensitive filesystems this may return '' but must not throw
check('accepts uppercase icon name', !throws(function () { Icon::get('Pix'); }));
check('unknown icon returns empty string', Icon::get('does-not-exist') === '');

// CRK-9896: path traversal
foreach (['../home', '../../config', '..', '/etc/passwd', 'home/../home', 'nimbus-icons\\..\\x', "home\0", "home\n", '', '.hidden', '-x'] as $n) {
    check('rejects name ' . json_encode($n), throws(function () use ($n) { Icon::get($n); }));
}

// CRK-9897: XSS through color
foreach (['red" onload="alert(1)', '"><script>alert(1)</script>', "red\n", 'url(javascript:alert(1))', 'rgb(0,0,0)', '#12345', '#ggg', '', "red'", 'foo', 'redd'] as $c) {
    check('rejects color ' . json_encode($c), throws(function () use ($c) { Icon::get('home', 16, $c); }));
}

echo $failures === 0 ? "All tests passed\n" : "$failures test(s) failed\n";
exit($failures === 0 ? 0 : 1);
