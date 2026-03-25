<?php
/**
 * Dynamic CAPTCHA image endpoint for the authentication forms.
 *
 * Generates a six-character PNG CAPTCHA, stores the active challenge in the
 * session, and returns a no-cache image response. The challenge is consumed by
 * LoginController and RegisterController during form submission.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

const CAPTCHA_WIDTH = 173;
const CAPTCHA_HEIGHT = 50;
const CAPTCHA_LENGTH = 6;
const CAPTCHA_TTL_SECONDS = 180;
const CAPTCHA_CHARSET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

/**
 * @return string
 */
function generateCaptchaCode(int $length = CAPTCHA_LENGTH): string
{
    $code = '';
    $maxIndex = strlen(CAPTCHA_CHARSET) - 1;

    for ($index = 0; $index < $length; $index++) {
        $code .= CAPTCHA_CHARSET[random_int(0, $maxIndex)];
    }

    return $code;
}

/**
 * @return string
 */
function getCaptchaFontPath(): string
{
    return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'fonts' . DIRECTORY_SEPARATOR . 'DejaVuSansMono-Bold.ttf';
}

function sendCaptchaError(string $message, int $statusCode = 500): void
{
    http_response_code($statusCode);
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    header('X-Content-Type-Options: nosniff');
    echo $message;
    exit;
}

/**
 * @param resource $image
 */
function allocateColor($image, array $rgb, int $alpha = 0): int
{
    return imagecolorallocatealpha($image, $rgb[0], $rgb[1], $rgb[2], $alpha);
}

/**
 * @param resource $image
 */
function drawNoiseLines($image, int $width, int $height): void
{
    for ($lineIndex = 0; $lineIndex < 2; $lineIndex++) {
        $lineColor = allocateColor(
            $image,
            [random_int(80, 135), random_int(120, 165), random_int(160, 210)],
            random_int(60, 90)
        );

        imagesetthickness($image, random_int(1, 2));
        imageline(
            $image,
            random_int(0, 20),
            random_int(8, $height - 8),
            random_int($width - 20, $width),
            random_int(8, $height - 8),
            $lineColor
        );
    }

    imagesetthickness($image, 1);
}

/**
 * @param resource $image
 */
function drawNoiseDots($image, int $width, int $height): void
{
    $dotCount = random_int(35, 50);

    for ($dotIndex = 0; $dotIndex < $dotCount; $dotIndex++) {
        $dotColor = allocateColor(
            $image,
            [random_int(70, 160), random_int(110, 190), random_int(150, 220)],
            random_int(70, 95)
        );

        imagesetpixel($image, random_int(0, $width - 1), random_int(0, $height - 1), $dotColor);
    }
}

/**
 * @param resource $image
 */
function drawCaptchaText($image, string $code, string $fontPath): void
{
    $x = 12;

    foreach (str_split($code) as $character) {
        $fontSize = random_int(18, 22);
        $angle = random_int(-18, 18);
        $baseline = random_int(34, 41);
        $textColor = allocateColor(
            $image,
            [random_int(12, 45), random_int(70, 115), random_int(120, 170)]
        );

        $x += random_int(1, 3);
        imagettftext($image, $fontSize, $angle, $x, $baseline, $textColor, $fontPath, $character);
        $x += 22 + random_int(-1, 3);
    }
}

if (!extension_loaded('gd') || !function_exists('imagecreatetruecolor') || !function_exists('imagettftext')) {
    sendCaptchaError('GD library is not available for CAPTCHA rendering.');
}

$fontPath = getCaptchaFontPath();
if (!is_file($fontPath) || !is_readable($fontPath)) {
    sendCaptchaError('CAPTCHA font asset is missing.');
}

$image = imagecreatetruecolor(CAPTCHA_WIDTH, CAPTCHA_HEIGHT);
if ($image === false) {
    sendCaptchaError('Unable to initialize CAPTCHA image.');
}

imagealphablending($image, true);
imagesavealpha($image, true);

if (function_exists('imageantialias')) {
    imageantialias($image, true);
}

$backgroundColor = allocateColor($image, [245, 249, 252]);
$accentBandColor = allocateColor($image, [229, 239, 247]);
imagefilledrectangle($image, 0, 0, CAPTCHA_WIDTH, CAPTCHA_HEIGHT, $backgroundColor);
imagefilledrectangle($image, 0, 34, CAPTCHA_WIDTH, CAPTCHA_HEIGHT, $accentBandColor);

$code = generateCaptchaCode();
$issuedAt = time();

$_SESSION['captcha_challenge'] = [
    'code' => $code,
    'issued_at' => $issuedAt,
    'expires_at' => $issuedAt + CAPTCHA_TTL_SECONDS,
];

drawNoiseLines($image, CAPTCHA_WIDTH, CAPTCHA_HEIGHT);
drawNoiseDots($image, CAPTCHA_WIDTH, CAPTCHA_HEIGHT);
drawCaptchaText($image, $code, $fontPath);

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('X-Content-Type-Options: nosniff');

imagepng($image);
imagedestroy($image);
