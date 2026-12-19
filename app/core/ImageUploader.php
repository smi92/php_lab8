<?php
/** Проверка загруженной картинки, сохранение и создание миниатюры через GD. */
class ImageUploader
{
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    public static function save(array $file): string
    {
        $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($code === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException('Выберите файл изображения.');
        }
        if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE || $file['size'] > config('upload_max')) {
            throw new RuntimeException('Файл слишком большой. Максимум — ' . round(config('upload_max') / 1048576) . ' МБ.');
        }
        if ($code !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Не удалось загрузить файл. Попробуйте ещё раз.');
        }

        $info = @getimagesize($file['tmp_name']);
        if (!$info || !isset(self::TYPES[$info['mime']])) {
            throw new RuntimeException('Допустимы только изображения JPG, PNG, GIF и WebP.');
        }

        $root = dirname(__DIR__, 2) . '/uploads';
        if (!is_dir("$root/thumbs")) {
            mkdir("$root/thumbs", 0755, true);
        }

        $name = bin2hex(random_bytes(8)) . '.' . self::TYPES[$info['mime']];
        if (!move_uploaded_file($file['tmp_name'], "$root/$name")) {
            throw new RuntimeException('Не удалось сохранить файл на сервере (проверьте права на папку uploads).');
        }
        self::makeThumb("$root/$name", "$root/thumbs/$name", $info['mime'], (int) config('thumb_size'));
        return $name;
    }

    public static function delete(string $filename): void
    {
        $root = dirname(__DIR__, 2) . '/uploads';
        @unlink("$root/$filename");
        @unlink("$root/thumbs/$filename");
    }

    private static function makeThumb(string $src, string $dst, string $mime, int $max): void
    {
        $img = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($src),
            'image/png'  => imagecreatefrompng($src),
            'image/gif'  => imagecreatefromgif($src),
            'image/webp' => imagecreatefromwebp($src),
        };
        $w = imagesx($img);
        $h = imagesy($img);
        $k = min(1, $max / max($w, $h));
        $nw = max(1, (int) round($w * $k));
        $nh = max(1, (int) round($h * $k));

        $thumb = imagecreatetruecolor($nw, $nh);
        if ($mime !== 'image/jpeg') {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            imagefill($thumb, 0, 0, imagecolorallocatealpha($thumb, 0, 0, 0, 127));
        }
        imagecopyresampled($thumb, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);

        match ($mime) {
            'image/jpeg' => imagejpeg($thumb, $dst, 85),
            'image/png'  => imagepng($thumb, $dst),
            'image/gif'  => imagegif($thumb, $dst),
            'image/webp' => imagewebp($thumb, $dst, 85),
        };
        imagedestroy($img);
        imagedestroy($thumb);
    }
}
