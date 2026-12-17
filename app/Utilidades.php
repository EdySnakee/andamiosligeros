<?php

namespace App;

class Utilidades
{
	public function remplaza_caracteres($string){
        $string = trim($string);
        $string = str_replace(
            array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
            array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
            $string
        );
        $string = str_replace(
            array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
            array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
            $string
        );
        $string = str_replace(
            array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
            array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
            $string
        );

        $string = str_replace(
            array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
            array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
            $string
        );
        $string = str_replace(
            array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
            array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
            $string
        );
        $string = str_replace(
            array('ñ', 'Ñ', 'ç', 'Ç'),
            array('n', 'N', 'c', 'C',),
            $string
        );
        //Esta parte se encarga de eliminar cualquier caracter extraño
        $string = str_replace(
            array("\\", "¨", "º", "-", "~",
                 "#", "@", "|", "!", "\"",
                 "·", "$", "%", "&", "/",
                 "(", ")", "?", "'", "¡",
                 "¿", "[", "^", "`", "]",
                 "+", "}", "{", "¨", "´",
                 ">", "< ", ";", ",", ":",
                 " "),
            '-',
            $string
        );
        return $string;
    }
    public function remplaza_caracteres_fotos($string)
    {
        $string = trim($string);
         $string = str_replace(
             array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
             array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
             $string
         );
         $string = str_replace(
             array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
             array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
             $string
         );
         $string = str_replace(
             array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
             array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
             $string
         );

         $string = str_replace(
             array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
             array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
             $string
         );
         $string = str_replace(
             array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
             array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
             $string
         );
         $string = str_replace(
             array('ñ', 'Ñ', 'ç', 'Ç'),
             array('n', 'N', 'c', 'C',),
             $string
         );
         //Esta parte se encarga de eliminar cualquier caracter extraño
         $string = str_replace(
             array("\\", "¨", "º", " ", "~",
                  "#", "@", "|", "!", "\"",
                  "·", "$", "%", "&", "/",
                  "(", ")", "?", "'", "¡",
                  "¿", "[", "^", "`", "]",
                  "+", "}", "{", "¨", "´",
                  ">", "< ", ";", ",", ":",
                  " ", "=", "*", "~","°"),
             '_',
             $string
         );
         return $string;
    }
    public function deleteDirectory($dir) {
        if (!file_exists($dir)) {
            return true;
        }

        if (!is_dir($dir)) {
            return unlink($dir);
        }

        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') {
                continue;
            }

            if (!deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
                return false;
            }

        }

        return rmdir($dir);
    }

    public function envia_Correos($correo_asesor, $titulo, $mensaje, $mail){

        $mail->ClearAddresses();
        $mail->Subject = $titulo;
        $mail->Username = "no-reply@andamiosligeros.com";
        $mail->Password = "?wj~M)szh+]H";
        $mail->Host = "mail.andamiosligeros.com";
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->IsSMTP();
        $mail->CharSet = 'UTF-8';
        $mail->SMTPAuth = true;
        $mail->IsHTML(true);
        $mail->From = $mail->Username;
        $mail->AddAddress($correo_asesor);
        $mail->Body = $mensaje;  
        if(!$mail->Send()) {
            return 'Mailer Error: ' . $mail->ErrorInfo;
        } else {
           return "correcto" . $mail->ErrorInfo;
        }
        $mail->ClearAddresses();

    }
    public static function fecha(){
        $dia=date("w");
        $day=date("d");
        $mes=date("m");
        switch ($dia) {
            case 0:
            $dia ="Domingo";
            break;

          case 1:
          $dia = "Lunes";
            break;
            case 2:
          $dia ="Martes";

                  break;

          case 3:
          $dia ="Miércoles";

                  break;
          case 4:
            $dia ="Jueves";
            break;
          case 5:
          $dia ="Viernes";
            break;
          case 6:
          $dia ="Sábado";
            break;

        }
        switch ($mes){
            case '01':
            $mes="Enero";
            break;
            case '02':
            $mes="Febrero";
            break;
            case '03':
            $mes="Marzo";
            break;
            case '04':
            $mes="Abril";
            break;
            case '05':
            $mes="Mayo";
            break;
            case '06':
            $mes="Junio";
            break;
            case '07':
            $mes="Julio";
            break;
            case '08':
            $mes="Agosto";
            break;
            case '09':
            $mes="Septiembre";
            break;
            case '10':
            $mes="Octubre";
            break;
            case '11':
            $mes="Noviembre";
            break;
            case '12':
            $mes="Diciembre";
            break;
        }
        $fecha="$dia ".$day." de ".$mes." de ".date("Y");
        return $fecha; 
    }

    public static function remplaza_caracteres_web($string){
        $string = trim($string);
        $string = str_replace(
            array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
            array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
            $string
        );
        $string = str_replace(
            array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
            array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
            $string
        );
        $string = str_replace(
            array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
            array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
            $string
        );

        $string = str_replace(
            array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
            array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
            $string
        );
        $string = str_replace(
            array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
            array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
            $string
        );
        $string = str_replace(
            array('ñ', 'Ñ', 'ç', 'Ç'),
            array('n', 'N', 'c', 'C',),
            $string
        );
        //Esta parte se encarga de eliminar cualquier caracter extraño
        $string = str_replace(
            array("\\", "¨", "º", "-", "~",
                 "#", "@", "|", "!", "\"",
                 "·", "$", "%", "&", "/",
                 "(", ")", "?", "'", "¡",
                 "¿", "[", "^", "`", "]",
                 "+", "}", "{", "¨", "´",
                 ">", "< ", ";", ",", ".", ":",
                 " "),
            ' ',
            $string
        );
        return $string;
    }

    /**
     * Comprueba si un nombre de archivo o ruta corresponde a un formato HEIC/HEIF
     */
    public static function isHeic($filename)
    {
        if (empty($filename)) {
            return false;
        }
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($ext, ['heic', 'heif']);
    }

    /**
     * Convierte y optimiza imágenes HEIC/HEIF a formato WebP (máximo 1920px de ancho y calidad 80%)
     */
    public static function convertHeicToWebp($sourcePath, $destinationWebpPath, $maxWidth = 1920, $quality = 80)
    {
        $tmpJpeg = sys_get_temp_dir() . '/' . uniqid('heic_') . '.jpg';

        // 1. Intentar con Imagick (si está disponible y soporta HEIC)
        if (extension_loaded('imagick')) {
            try {
                $imagick = new \Imagick();
                $imagick->readImage($sourcePath);
                $w = $imagick->getImageWidth();
                $h = $imagick->getImageHeight();
                if ($w > $maxWidth) {
                    $newH = (int) round(($h * $maxWidth) / $w);
                    $imagick->resizeImage($maxWidth, $newH, \Imagick::FILTER_LANCZOS, 1);
                }
                $imagick->setImageFormat('webp');
                $imagick->setImageCompressionQuality($quality);
                $imagick->writeImage($destinationWebpPath);
                $imagick->clear();
                $imagick->destroy();
                if (file_exists($destinationWebpPath) && filesize($destinationWebpPath) > 0) {
                    return true;
                }
            } catch (\Exception $e) {
                // Continuar a otros métodos si falla Imagick
            }
        }

        // 2. Intentar con sips (macOS nativo)
        if (file_exists('/usr/bin/sips')) {
            exec('/usr/bin/sips -s format jpeg ' . escapeshellarg($sourcePath) . ' --out ' . escapeshellarg($tmpJpeg) . ' 2>/dev/null', $out, $ret);
            if ($ret === 0 && file_exists($tmpJpeg)) {
                $img = @imagecreatefromjpeg($tmpJpeg);
                @unlink($tmpJpeg);
                if ($img) {
                    $w = imagesx($img);
                    $h = imagesy($img);
                    if ($w > $maxWidth) {
                        $newH = (int) round(($h * $maxWidth) / $w);
                        $resized = imagecreatetruecolor($maxWidth, $newH);
                        imagecopyresampled($resized, $img, 0, 0, 0, 0, $maxWidth, $newH, $w, $h);
                        imagedestroy($img);
                        $img = $resized;
                    }
                    $res = @imagewebp($img, $destinationWebpPath, $quality);
                    imagedestroy($img);
                    if ($res && file_exists($destinationWebpPath) && filesize($destinationWebpPath) > 0) {
                        return true;
                    }
                }
            }
        }

        // 3. Intentar con heif-convert (Linux / cPanel)
        if (function_exists('exec')) {
            exec('which heif-convert 2>/dev/null', $whichOut, $whichRet);
            if ($whichRet === 0) {
                exec('heif-convert ' . escapeshellarg($sourcePath) . ' ' . escapeshellarg($tmpJpeg) . ' 2>/dev/null', $out, $ret);
                if ($ret === 0 && file_exists($tmpJpeg)) {
                    $img = @imagecreatefromjpeg($tmpJpeg);
                    @unlink($tmpJpeg);
                    if ($img) {
                        $w = imagesx($img);
                        $h = imagesy($img);
                        if ($w > $maxWidth) {
                            $newH = (int) round(($h * $maxWidth) / $w);
                            $resized = imagecreatetruecolor($maxWidth, $newH);
                            imagecopyresampled($resized, $img, 0, 0, 0, 0, $maxWidth, $newH, $w, $h);
                            imagedestroy($img);
                            $img = $resized;
                        }
                        $res = @imagewebp($img, $destinationWebpPath, $quality);
                        imagedestroy($img);
                        if ($res && file_exists($destinationWebpPath) && filesize($destinationWebpPath) > 0) {
                            return true;
                        }
                    }
                }
            }
        }

        return false;
    }

    /**
     * Procesa una imagen subida: si es HEIC la convierte a WebP; de lo contrario la mueve a su destino.
     * Retorna el nombre final del archivo guardado, o null si falla.
     */
    public static function guardarImagenOptimizada($tmpName, $originalName, $destinationDir, $prefix = '')
    {
        if (!file_exists($destinationDir)) {
            mkdir($destinationDir, 0777, true);
        }

        $cleanName = (new self())->remplaza_caracteres_fotos($originalName);
        $finalName = (!empty($prefix) ? $prefix . '_' : '') . $cleanName;

        if (self::isHeic($originalName) || self::isHeic($finalName)) {
            $baseName = pathinfo($finalName, PATHINFO_FILENAME);
            $finalName = $baseName . '.webp';
            $destPath = rtrim($destinationDir, '/') . '/' . $finalName;
            $converted = self::convertHeicToWebp($tmpName, $destPath);
            if ($converted) {
                return $finalName;
            }
        }

        // Si no es HEIC o falló la conversión HEIC, mover archivo estándar
        $destPath = rtrim($destinationDir, '/') . '/' . $finalName;
        if (@move_uploaded_file($tmpName, $destPath)) {
            return $finalName;
        }

        return null;
    }

    /**
     * Resuelve una ruta relativa a public_path() o URL completa a una ruta absoluta existente en disco.
     *
     * @param string $ruta_relativa_public
     * @return string
     */
    protected static function resolverRutaPublicaImagen($ruta_relativa_public)
    {
        if (empty($ruta_relativa_public)) {
            return "";
        }

        if (strpos($ruta_relativa_public, 'http://') === 0 || strpos($ruta_relativa_public, 'https://') === 0) {
            $parsed = parse_url($ruta_relativa_public, PHP_URL_PATH);
            $ruta_relativa_public = $parsed ? urldecode($parsed) : $ruta_relativa_public;
        }

        $path = public_path() . '/' . ltrim($ruta_relativa_public, '/');
        if (!is_file($path)) {
            return "";
        }

        return realpath($path) ?: $path;
    }

    /**
     * Devuelve el directorio escribible de caché para imágenes optimizadas de PDF, o null si no es escribible.
     *
     * @return string|null
     */
    protected static function obtenerDirectorioCacheImagenesPdf()
    {
        $dir = storage_path('framework/cache/pdf_images');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        if (is_dir($dir) && is_writable($dir)) {
            return realpath($dir) ?: $dir;
        }

        return null;
    }

    /**
     * Crea un recurso GD desde archivo según su tipo real detectado por getimagesize().
     *
     * @param string $path
     * @param int|null $imgType
     * @return resource|\GdImage|false
     */
    protected static function cargarImagenGdDesdeArchivo($path, $imgType = null)
    {
        if (!extension_loaded('gd')) {
            return false;
        }

        switch ($imgType) {
            case IMAGETYPE_JPEG:
                if (function_exists('imagecreatefromjpeg')) {
                    $img = @imagecreatefromjpeg($path);
                    if ($img !== false) {
                        return $img;
                    }
                }
                break;
            case IMAGETYPE_PNG:
                if (function_exists('imagecreatefrompng')) {
                    $img = @imagecreatefrompng($path);
                    if ($img !== false) {
                        return $img;
                    }
                }
                break;
            case IMAGETYPE_GIF:
                if (function_exists('imagecreatefromgif')) {
                    $img = @imagecreatefromgif($path);
                    if ($img !== false) {
                        return $img;
                    }
                }
                break;
            case IMAGETYPE_WEBP:
                if (function_exists('imagecreatefromwebp')) {
                    $img = @imagecreatefromwebp($path);
                    if ($img !== false) {
                        return $img;
                    }
                }
                break;
        }

        $data = @file_get_contents($path);
        if (!$data) {
            return false;
        }

        return @imagecreatefromstring($data);
    }

    /**
     * Guarda una imagen JPEG optimizada en caché de forma atómica.
     *
     * @param resource|\GdImage $gdImg
     * @param string $cacheFile
     * @param int $quality
     * @return bool
     */
    protected static function guardarJpegCacheAtomico($gdImg, $cacheFile, $quality)
    {
        $tmpFile = $cacheFile . '.' . uniqid('tmp_', true) . '.jpg';
        $ok = @imagejpeg($gdImg, $tmpFile, $quality);
        if ($ok && is_file($tmpFile) && filesize($tmpFile) > 0) {
            if (@rename($tmpFile, $cacheFile)) {
                return true;
            }
            @unlink($tmpFile);
        } elseif (is_file($tmpFile)) {
            @unlink($tmpFile);
        }

        return false;
    }

    /**
     * Convierte, aplana sobre fondo blanco y redimensiona una imagen a JPEG optimizado para DomPDF,
     * guardándola en caché en disco para evitar el procesamiento lento de PNG con canal alfa en Cpdf.
     * Retorna la ruta absoluta local lista para usarse directamente en <img src="..."> de DomPDF.
     *
     * @param string $ruta_relativa_public Ruta relativa desde public_path() o URL
     * @param int $maxDim Dimensión máxima (ancho/alto) en píxeles
     * @param int $quality Calidad JPEG (1-100)
     * @return string Ruta local absoluta del archivo JPEG (o imagen original en fallback), o "" si no existe
     */
    public static function obtenerImagenPdf($ruta_relativa_public, $maxDim = 1000, $quality = 82)
    {
        $path = self::resolverRutaPublicaImagen($ruta_relativa_public);
        if ($path === "") {
            return "";
        }

        try {
            $info = @getimagesize($path);
            if ($info === false) {
                return $path;
            }

            $srcW = (int) $info[0];
            $srcH = (int) $info[1];
            $imgType = (int) $info[2];
            $fsize = @filesize($path) ?: 0;

            if ($srcW <= 0 || $srcH <= 0) {
                return $path;
            }

            // Atajo rápido: si ya es JPEG ligero dentro del límite de dimensiones, usarlo directo sin re-procesar
            if ($imgType === IMAGETYPE_JPEG && $srcW <= $maxDim && $srcH <= $maxDim && $fsize <= 300000) {
                return $path;
            }

            // Para imágenes pequeñas (como códigos QR) usar calidad alta para preservar nitidez
            $effectiveQuality = ($srcW <= 300 && $srcH <= 300) ? max((int) $quality, 95) : (int) $quality;

            $mtime = @filemtime($path) ?: 0;
            $cacheDir = self::obtenerDirectorioCacheImagenesPdf();
            $cacheFile = $cacheDir
                ? ($cacheDir . '/img_' . md5($path . '|' . $mtime . '|' . $fsize . '|' . $maxDim . '|' . $effectiveQuality) . '.jpg')
                : null;

            if ($cacheFile && is_file($cacheFile) && filesize($cacheFile) > 0) {
                return realpath($cacheFile) ?: $cacheFile;
            }

            if ($cacheFile && extension_loaded('gd')) {
                $srcImg = self::cargarImagenGdDesdeArchivo($path, $imgType);
                if ($srcImg !== false) {
                    $w = imagesx($srcImg);
                    $h = imagesy($srcImg);

                    if ($w > 0 && $h > 0) {
                        $scale = ($w > $maxDim || $h > $maxDim) ? min($maxDim / $w, $maxDim / $h) : 1.0;
                        $nw = max(1, (int) round($w * $scale));
                        $nh = max(1, (int) round($h * $scale));

                        $dstImg = imagecreatetruecolor($nw, $nh);
                        $white = imagecolorallocate($dstImg, 255, 255, 255);
                        imagefilledrectangle($dstImg, 0, 0, $nw, $nh, $white);
                        imagealphablending($dstImg, true);

                        if ($nw === $w && $nh === $h) {
                            imagecopy($dstImg, $srcImg, 0, 0, 0, 0, $w, $h);
                        } else {
                            imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $nw, $nh, $w, $h);
                        }

                        if (PHP_VERSION_ID < 80000) {
                            @imagedestroy($srcImg);
                        }

                        $saved = self::guardarJpegCacheAtomico($dstImg, $cacheFile, $effectiveQuality);

                        if (PHP_VERSION_ID < 80000) {
                            @imagedestroy($dstImg);
                        }

                        if ($saved) {
                            return realpath($cacheFile) ?: $cacheFile;
                        }
                    } elseif (PHP_VERSION_ID < 80000) {
                        @imagedestroy($srcImg);
                    }
                }
            }

            return $path;
        } catch (\Exception $e) {
            return $path;
        }
    }

    /**
     * Retorna una imagen en Base64 optimizada a JPEG (convirtiendo PNG con transparencia, WebP y JPG grandes
     * y reutilizando caché en disco) para compatibilidad total y alto rendimiento en DomPDF.
     * Soporta rutas relativas a public_path() o URLs completas.
     *
     * @param string $ruta_relativa_public Ruta relativa desde public_path() (ej: /storage/...) o URL
     * @param int $maxDim Dimensión máxima en píxeles
     * @param int $quality Calidad JPEG (1-100)
     * @return string Data URI en base64 o string vacío si no existe/falla
     */
    public static function obtenerImagenBase64($ruta_relativa_public, $maxDim = 1000, $quality = 82)
    {
        $path = self::resolverRutaPublicaImagen($ruta_relativa_public);
        if ($path === "") {
            return "";
        }

        try {
            $optimizedPath = self::obtenerImagenPdf($ruta_relativa_public, $maxDim, $quality);
            if ($optimizedPath !== "" && $optimizedPath !== $path && is_file($optimizedPath)) {
                $data = @file_get_contents($optimizedPath);
                if ($data) {
                    return 'data:image/jpeg;base64,' . base64_encode($data);
                }
            }

            $info = @getimagesize($path);
            $imgType = $info ? (int) $info[2] : 0;
            $srcW = $info ? (int) $info[0] : 0;
            $srcH = $info ? (int) $info[1] : 0;
            $fsize = @filesize($path) ?: 0;

            // Si ya es JPEG compacto, devolver directo
            if ($imgType === IMAGETYPE_JPEG && $srcW <= $maxDim && $srcH <= $maxDim && $fsize <= 300000) {
                $data = @file_get_contents($path);
                return $data ? ('data:image/jpeg;base64,' . base64_encode($data)) : "";
            }

            // Fallback en memoria si el directorio de caché no fuera escribible
            if (extension_loaded('gd')) {
                $srcImg = self::cargarImagenGdDesdeArchivo($path, $imgType);
                if ($srcImg !== false) {
                    $w = imagesx($srcImg);
                    $h = imagesy($srcImg);
                    if ($w > 0 && $h > 0) {
                        $scale = ($w > $maxDim || $h > $maxDim) ? min($maxDim / $w, $maxDim / $h) : 1.0;
                        $nw = max(1, (int) round($w * $scale));
                        $nh = max(1, (int) round($h * $scale));
                        $effectiveQuality = ($w <= 300 && $h <= 300) ? max((int) $quality, 95) : (int) $quality;

                        $dstImg = imagecreatetruecolor($nw, $nh);
                        $white = imagecolorallocate($dstImg, 255, 255, 255);
                        imagefilledrectangle($dstImg, 0, 0, $nw, $nh, $white);
                        imagealphablending($dstImg, true);

                        if ($nw === $w && $nh === $h) {
                            imagecopy($dstImg, $srcImg, 0, 0, 0, 0, $w, $h);
                        } else {
                            imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $nw, $nh, $w, $h);
                        }

                        if (PHP_VERSION_ID < 80000) {
                            @imagedestroy($srcImg);
                        }

                        ob_start();
                        imagejpeg($dstImg, null, $effectiveQuality);
                        $convertedData = ob_get_clean();

                        if (PHP_VERSION_ID < 80000) {
                            @imagedestroy($dstImg);
                        }

                        if ($convertedData) {
                            return 'data:image/jpeg;base64,' . base64_encode($convertedData);
                        }
                    } elseif (PHP_VERSION_ID < 80000) {
                        @imagedestroy($srcImg);
                    }
                }
            }

            $data = @file_get_contents($path);
            if (!$data) {
                return "";
            }

            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            return 'data:image/' . ($ext === 'jpg' ? 'jpeg' : $ext) . ';base64,' . base64_encode($data);
        } catch (\Exception $e) {
            return "";
        }
    }

    /**
     * Genera (y cachea en disco) la versión JPEG optimizada del banner para cotización PDF.
     * Mantiene proporciones completas cuando no excede $maxHeightPt, o aplica recorte cover centrado
     * cuando desbordaría la página 1. Retorna la ruta local absoluta para DomPDF.
     *
     * @param string $ruta_relativa_public Ruta relativa desde public_path() o URL
     * @param float|int $maxHeightPt Altura máxima permitida en puntos antes de recortar (default: 320)
     * @param float|int $pageWidthPt Ancho útil de la página en puntos (default: 540)
     * @param int $maxWidthPx Ancho máximo en píxeles para la imagen final
     * @param int $quality Calidad JPEG
     * @return string Ruta local absoluta o string vacío si no existe
     */
    public static function obtenerBannerCotizacionPdf($ruta_relativa_public, $maxHeightPt = 320, $pageWidthPt = 540, $maxWidthPx = 1200, $quality = 85)
    {
        $path = self::resolverRutaPublicaImagen($ruta_relativa_public);
        if ($path === "") {
            return "";
        }

        try {
            $info = @getimagesize($path);
            if ($info === false) {
                return $path;
            }

            $srcW = (int) $info[0];
            $srcH = (int) $info[1];
            $imgType = (int) $info[2];
            $fsize = @filesize($path) ?: 0;

            if ($srcW <= 0 || $srcH <= 0) {
                return $path;
            }

            $naturalHeightPt = $pageWidthPt * ($srcH / $srcW);
            $needsCrop = ($naturalHeightPt > $maxHeightPt);

            // Atajo rápido: JPEG ligero que no excede altura ni ancho máximo
            if (!$needsCrop && $imgType === IMAGETYPE_JPEG && $srcW <= $maxWidthPx && $fsize <= 350000) {
                return $path;
            }

            $mtime = @filemtime($path) ?: 0;
            $cacheDir = self::obtenerDirectorioCacheImagenesPdf();
            $cacheKey = 'banner|' . $path . '|' . $mtime . '|' . $fsize . '|'
                . ($needsCrop ? round((float) $maxHeightPt, 2) : 'nocrop') . '|'
                . round((float) $pageWidthPt, 2) . '|' . $maxWidthPx . '|' . $quality;
            $cacheFile = $cacheDir ? ($cacheDir . '/banner_' . md5($cacheKey) . '.jpg') : null;

            if ($cacheFile && is_file($cacheFile) && filesize($cacheFile) > 0) {
                return realpath($cacheFile) ?: $cacheFile;
            }

            if ($cacheFile && extension_loaded('gd')) {
                $srcImg = self::cargarImagenGdDesdeArchivo($path, $imgType);
                if ($srcImg !== false) {
                    $w = imagesx($srcImg);
                    $h = imagesy($srcImg);

                    if ($w > 0 && $h > 0) {
                        if (!$needsCrop) {
                            $targetW = min($maxWidthPx, $w);
                            $targetH = max(1, (int) round($h * ($targetW / $w)));

                            $dstImg = imagecreatetruecolor($targetW, $targetH);
                            $white = imagecolorallocate($dstImg, 255, 255, 255);
                            imagefilledrectangle($dstImg, 0, 0, $targetW, $targetH, $white);
                            imagealphablending($dstImg, true);

                            if ($targetW === $w && $targetH === $h) {
                                imagecopy($dstImg, $srcImg, 0, 0, 0, 0, $w, $h);
                            } else {
                                imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $targetW, $targetH, $w, $h);
                            }
                        } else {
                            $targetRatio = $pageWidthPt / $maxHeightPt;
                            $srcRatio = $w / $h;

                            $targetW = min($maxWidthPx, max(750, $w));
                            $targetH = max(1, (int) round($targetW / $targetRatio));

                            $dstImg = imagecreatetruecolor($targetW, $targetH);
                            $white = imagecolorallocate($dstImg, 255, 255, 255);
                            imagefilledrectangle($dstImg, 0, 0, $targetW, $targetH, $white);
                            imagealphablending($dstImg, true);

                            if ($srcRatio > $targetRatio) {
                                $cropH = $h;
                                $cropW = (int) round($h * $targetRatio);
                                $srcX = (int) round(($w - $cropW) / 2);
                                $srcY = 0;
                            } else {
                                $cropW = $w;
                                $cropH = (int) round($w / $targetRatio);
                                $srcX = 0;
                                $srcY = (int) round(($h - $cropH) / 2);
                            }

                            imagecopyresampled($dstImg, $srcImg, 0, 0, $srcX, $srcY, $targetW, $targetH, $cropW, $cropH);
                        }

                        if (PHP_VERSION_ID < 80000) {
                            @imagedestroy($srcImg);
                        }

                        $saved = self::guardarJpegCacheAtomico($dstImg, $cacheFile, (int) $quality);

                        if (PHP_VERSION_ID < 80000) {
                            @imagedestroy($dstImg);
                        }

                        if ($saved) {
                            return realpath($cacheFile) ?: $cacheFile;
                        }
                    } elseif (PHP_VERSION_ID < 80000) {
                        @imagedestroy($srcImg);
                    }
                }
            }

            return $path;
        } catch (\Exception $e) {
            return $path;
        }
    }

    /**
     * Retorna el banner para la cotización en Base64 (reutilizando caché optimizado en disco).
     *
     * @param string $ruta_relativa_public Ruta relativa desde public_path() o URL
     * @param float|int $maxHeightPt Altura máxima permitida en puntos antes de recortar (default: 320)
     * @param float|int $pageWidthPt Ancho útil de la página en puntos (default: 540)
     * @return string Data URI en base64 o string vacío si no existe
     */
    public static function obtenerBannerCotizacionBase64($ruta_relativa_public, $maxHeightPt = 320, $pageWidthPt = 540)
    {
        $path = self::resolverRutaPublicaImagen($ruta_relativa_public);
        if ($path === "") {
            return "";
        }

        try {
            $optimizedPath = self::obtenerBannerCotizacionPdf($ruta_relativa_public, $maxHeightPt, $pageWidthPt);
            if ($optimizedPath !== "" && $optimizedPath !== $path && is_file($optimizedPath)) {
                $data = @file_get_contents($optimizedPath);
                if ($data) {
                    return 'data:image/jpeg;base64,' . base64_encode($data);
                }
            }

            $info = @getimagesize($path);
            $imgType = $info ? (int) $info[2] : 0;
            $srcW = $info ? (int) $info[0] : 0;
            $srcH = $info ? (int) $info[1] : 0;

            if ($srcW > 0 && $srcH > 0) {
                $naturalHeightPt = $pageWidthPt * ($srcH / $srcW);
                $needsCrop = ($naturalHeightPt > $maxHeightPt);

                if (!$needsCrop && $imgType === IMAGETYPE_JPEG && $srcW <= 1200) {
                    $data = @file_get_contents($path);
                    return $data ? ('data:image/jpeg;base64,' . base64_encode($data)) : "";
                }

                // Fallback en memoria si el directorio de caché no es escribible
                if (extension_loaded('gd')) {
                    $srcImg = self::cargarImagenGdDesdeArchivo($path, $imgType);
                    if ($srcImg !== false) {
                        if (!$needsCrop) {
                            $targetW = min(1200, $srcW);
                            $targetH = max(1, (int) round($srcH * ($targetW / $srcW)));
                            $dstImg = imagecreatetruecolor($targetW, $targetH);
                            $white = imagecolorallocate($dstImg, 255, 255, 255);
                            imagefilledrectangle($dstImg, 0, 0, $targetW, $targetH, $white);
                            imagealphablending($dstImg, true);
                            imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $targetW, $targetH, $srcW, $srcH);
                        } else {
                            $targetRatio = $pageWidthPt / $maxHeightPt;
                            $srcRatio = $srcW / $srcH;
                            $targetW = min(1200, max(750, $srcW));
                            $targetH = max(1, (int) round($targetW / $targetRatio));
                            $dstImg = imagecreatetruecolor($targetW, $targetH);
                            $white = imagecolorallocate($dstImg, 255, 255, 255);
                            imagefilledrectangle($dstImg, 0, 0, $targetW, $targetH, $white);
                            imagealphablending($dstImg, true);
                            if ($srcRatio > $targetRatio) {
                                $cropH = $srcH;
                                $cropW = (int) round($srcH * $targetRatio);
                                $srcX = (int) round(($srcW - $cropW) / 2);
                                $srcY = 0;
                            } else {
                                $cropW = $srcW;
                                $cropH = (int) round($srcW / $targetRatio);
                                $srcX = 0;
                                $srcY = (int) round(($srcH - $cropH) / 2);
                            }
                            imagecopyresampled($dstImg, $srcImg, 0, 0, $srcX, $srcY, $targetW, $targetH, $cropW, $cropH);
                        }

                        if (PHP_VERSION_ID < 80000) {
                            @imagedestroy($srcImg);
                        }

                        ob_start();
                        imagejpeg($dstImg, null, 85);
                        $convertedData = ob_get_clean();

                        if (PHP_VERSION_ID < 80000) {
                            @imagedestroy($dstImg);
                        }

                        if ($convertedData) {
                            return 'data:image/jpeg;base64,' . base64_encode($convertedData);
                        }
                    }
                }
            }

            $data = @file_get_contents($path);
            if (!$data) {
                return "";
            }

            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            return 'data:image/' . ($ext === 'jpg' ? 'jpeg' : $ext) . ';base64,' . base64_encode($data);
        } catch (\Exception $e) {
            return "";
        }
    }

    /**
     * Alias compatible de banner para código existente.
     */
    public static function obtenerImagenCoverBase64($ruta_relativa_public, $targetW = 750, $targetH = 140)
    {
        return self::obtenerBannerCotizacionBase64($ruta_relativa_public);
    }

    /**
     * Elimina párrafos vacíos de Quill al inicio/final y colapsa saltos múltiples consecutivos.
     *
     * @param  string|null $html
     * @return string
     */
    public static function limpiarHtmlFicha($html)
    {
        $html = (string) $html;
        if (trim($html) === '') {
            return '';
        }

        $vacio = '<p[^>]*>(?:\s|&nbsp;|&#160;|<br\s*/?>)*</p>';

        $res = preg_replace('~(?:' . $vacio . '\s*)+$~i', '', $html);
        if ($res !== null) {
            $html = $res;
        }

        $res = preg_replace('~^\s*(?:' . $vacio . '\s*)+~i', '', $html);
        if ($res !== null) {
            $html = $res;
        }

        $res = preg_replace('~(?:' . $vacio . '\s*){2,}~i', '<p><br></p>', $html);
        if ($res !== null) {
            $html = $res;
        }

        return trim($html);
    }
}

