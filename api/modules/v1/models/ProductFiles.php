<?php

namespace api\modules\v1\models;

use Yii;

class ProductFiles extends \common\models\ProductFiles
{
    public function fields()
    {
        return [
            'title' => 'name',
            'size' => function (self $model) {
                return $this->_file($model->path);
            },
            'src' => function (self $model) {
                return $this->_fileUrl($model->path);
            },
        ];
    }

    protected function _file($filename)
    {
        if (!empty($filename)) {
            $file = Yii::getAlias('@frontend') . DIRECTORY_SEPARATOR . Yii::$app->params['import.subDir'] . $filename;
            if (file_exists($file)) {
                return $this->_formatSizeUnits(filesize($file));
            }
        }
        return 'no file on server';
    }

    protected function _fileUrl($filename)
    {
        if (!empty($filename)) {
            $file = Yii::getAlias('@frontend') . DIRECTORY_SEPARATOR . Yii::$app->params['import.subDir'] . $filename;
            if (file_exists($file)) {
                return Yii::$app->urlManagerFrontend->createAbsoluteUrl(str_replace("web" . DIRECTORY_SEPARATOR, "", Yii::$app->params['import.subDir']) . $filename);
            }
        }
        return '';
    }

    protected function _formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }

        return $bytes;
    }
}
