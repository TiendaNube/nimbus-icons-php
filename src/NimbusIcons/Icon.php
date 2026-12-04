<?php
namespace Nimbus;
require_once __DIR__ . '/../../config.php';
/*
 * Nimbus Icons
 * Method to show Tiendanube Nimbus icons inline
 * Base repo: https://github.com/TiendaNube/nimbus-icons
 */
class Icon {

    private const NIMBUS_ICONS_PATH = STATIC_PATH . '/nimbus-icons/';

    // Uppercase allowed because some shipped icons (Infinite, Peso, Pix) use it
    private const NAME_PATTERN = '/^[a-zA-Z0-9][a-zA-Z0-9_-]*$/D';
    // Keywords (currentColor, inherit, transparent, named colors) or #rgb, #rgba, #rrggbb, #rrggbbaa
    private const COLOR_PATTERN = '/^(?:[a-zA-Z]+|#(?:[0-9a-fA-F]{3,4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8}))$/D';

    public static function get(string $name, int $size = 16, string $color = 'currentColor') {
        if (!preg_match(self::NAME_PATTERN, $name)) {
            throw new \InvalidArgumentException('Invalid icon name.');
        }
        if (!preg_match(self::COLOR_PATTERN, $color)) {
            throw new \InvalidArgumentException('Invalid icon color.');
        }

        // realpath also resolves symlinks, so a link pointing outside the icon dir is rejected
        $base = realpath(self::NIMBUS_ICONS_PATH);
        $path = realpath(self::NIMBUS_ICONS_PATH . $name . '.svg');
        if ($base === false || $path === false || strpos($path, $base . DIRECTORY_SEPARATOR) !== 0) {
            return '';
        }

        $icon_source = file_get_contents($path);

        $output = strtr($icon_source, array(
            'width="16"' => 'width="'. ($size) .'"',
            'height="16"' => 'height="'. ($size) .'"',
            '<svg' => '<svg fill="'. htmlspecialchars($color, ENT_QUOTES, 'UTF-8') .'"'
        ));

        return $output;
    }
}
