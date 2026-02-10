<?php

namespace common\components;

use Yii;
use yii\base\Component;
use yii\web\UploadedFile;

class ImageManager extends Component {

    protected $_baseDir;

    const DISPERSION = 2;

    public function init() {
        $this->_baseDir = Yii::getAlias('@frontend/web/images');
    }

    protected function _generateUniqueFilename($extension) {
        do {
            $basename = md5(uniqid() . time());

            $dir = $this->_baseDir . '/' . substr($basename, 0, self::DISPERSION) . '/' . substr($basename, -self::DISPERSION) . '/';
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            if (!is_dir($dir)) {
                return false;
            }

            $filename = $dir . $basename . '.' . $extension;
        } while (is_file($filename));

        return $filename;
    }

    public function upload(UploadedFile $image) {
        $result = getimagesize($image->tempName);
        if ($result === false) {
            return false;
        }

        list($w, $h, $type) = $result;
        switch ($type) {
        case IMAGETYPE_PNG:
            $extension = 'png';
            break;
        case IMAGETYPE_GIF:
            $extension = 'gif';
            break;
        case IMAGETYPE_JPEG:
        case IMAGETYPE_JPEG2000:
        default:
            $extension = 'jpg';
        }
        $filename = $this->_generateUniqueFilename($extension);

        $result = $image->saveAs($filename);
        if (!$result) {
            return false;
        }

        return basename($filename);
    }

    public function original($image) {
        list($basename, $extension) = explode('.', $image, 2);
        $imagePath = '/' . substr($basename, 0, self::DISPERSION) . '/' . substr($basename, -self::DISPERSION) . '/' . $image;
        $srcPath = $this->_baseDir . $imagePath;
        if (!is_file($srcPath)) {
            return null;
        }

        return Yii::$app->urlManagerFrontend->createAbsoluteUrl('/images' . $imagePath);
    }
}
