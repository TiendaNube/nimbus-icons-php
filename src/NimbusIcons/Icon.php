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

    // Icon files are lowercase; uppercase is still accepted so mixed-case calls keep returning '' instead of throwing
    private const NAME_PATTERN = '/^[a-zA-Z0-9][a-zA-Z0-9_-]*$/D';
    // #rgb, #rgba, #rrggbb, #rrggbbaa
    private const HEX_COLOR_PATTERN = '/^#(?:[0-9a-fA-F]{3,4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/D';
    // Lowercase; compared case-insensitively. SVG keywords plus the CSS named colors
    private const COLOR_KEYWORDS = [
        'currentcolor', 'inherit', 'transparent', 'none',
        'aliceblue', 'antiquewhite', 'aqua', 'aquamarine', 'azure', 'beige', 'bisque', 'black',
        'blanchedalmond', 'blue', 'blueviolet', 'brown', 'burlywood', 'cadetblue', 'chartreuse',
        'chocolate', 'coral', 'cornflowerblue', 'cornsilk', 'crimson', 'cyan', 'darkblue', 'darkcyan',
        'darkgoldenrod', 'darkgray', 'darkgreen', 'darkgrey', 'darkkhaki', 'darkmagenta',
        'darkolivegreen', 'darkorange', 'darkorchid', 'darkred', 'darksalmon', 'darkseagreen',
        'darkslateblue', 'darkslategray', 'darkslategrey', 'darkturquoise', 'darkviolet', 'deeppink',
        'deepskyblue', 'dimgray', 'dimgrey', 'dodgerblue', 'firebrick', 'floralwhite', 'forestgreen',
        'fuchsia', 'gainsboro', 'ghostwhite', 'gold', 'goldenrod', 'gray', 'green', 'greenyellow',
        'grey', 'honeydew', 'hotpink', 'indianred', 'indigo', 'ivory', 'khaki', 'lavender',
        'lavenderblush', 'lawngreen', 'lemonchiffon', 'lightblue', 'lightcoral', 'lightcyan',
        'lightgoldenrodyellow', 'lightgray', 'lightgreen', 'lightgrey', 'lightpink', 'lightsalmon',
        'lightseagreen', 'lightskyblue', 'lightslategray', 'lightslategrey', 'lightsteelblue',
        'lightyellow', 'lime', 'limegreen', 'linen', 'magenta', 'maroon', 'mediumaquamarine',
        'mediumblue', 'mediumorchid', 'mediumpurple', 'mediumseagreen', 'mediumslateblue',
        'mediumspringgreen', 'mediumturquoise', 'mediumvioletred', 'midnightblue', 'mintcream',
        'mistyrose', 'moccasin', 'navajowhite', 'navy', 'oldlace', 'olive', 'olivedrab', 'orange',
        'orangered', 'orchid', 'palegoldenrod', 'palegreen', 'paleturquoise', 'palevioletred',
        'papayawhip', 'peachpuff', 'peru', 'pink', 'plum', 'powderblue', 'purple', 'rebeccapurple',
        'red', 'rosybrown', 'royalblue', 'saddlebrown', 'salmon', 'sandybrown', 'seagreen',
        'seashell', 'sienna', 'silver', 'skyblue', 'slateblue', 'slategray', 'slategrey', 'snow',
        'springgreen', 'steelblue', 'tan', 'teal', 'thistle', 'tomato', 'turquoise', 'violet',
        'wheat', 'white', 'whitesmoke', 'yellow', 'yellowgreen',
    ];

    public static function get(string $name, int $size = 16, string $color = 'currentColor') {
        if (!preg_match(self::NAME_PATTERN, $name)) {
            throw new \InvalidArgumentException('Invalid icon name.');
        }
        if (!preg_match(self::HEX_COLOR_PATTERN, $color) && !in_array(strtolower($color), self::COLOR_KEYWORDS, true)) {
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
