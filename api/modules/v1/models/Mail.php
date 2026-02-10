<?php

namespace api\modules\v1\models;

use yii\base\InvalidArgumentException;
use yii\base\Model;
use yii\web\UploadedFile;
use yii\helpers\Url;
use Yii;

class Mail extends Model
{
    public $email;
    public $phone;
    public $name;
    public $description;
    public $typeForm;
    public $appType;
    public $isScratch;
    public $commonPrice;
    public $files;
    public $projectName;
    public $developmentsCount;

    static $stack = [
        0 => 'got my own stack',
        1 => 'from scratch',
    ];

    static $fields = [
        1 => [
            'appType' => 'Направление',
            'isScratch' => 'Стек',
            'developmentsCount' => 'Команда',
            'commonPrice' => 'Общая стоимость',
            'description' => 'Описание проекта',
            'phone' => 'Номер телефона',
            'email' => 'E-mail',
            'name' => 'Имя',
        ],
        2 => [
            'projectName' => 'Проект',
            'developmentsCount' => 'Команда',
            'commonPrice' => 'Общая стоимость',
            'description' => 'Описание проекта',
            'phone' => 'Номер телефона',
            'email' => 'E-mail',
            'name' => 'Имя',
        ],
        3 => [
            'description' => 'Вопрос',
            'phone' => 'Номер телефона',
            'email' => 'E-mail',
            'name' => 'Имя',
        ],
    ];

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['email', 'phone', 'name', 'description', 'typeForm'], 'required'],
            ['email', 'email'],
            ['typeForm', 'integer'],
            ['isScratch', function ($attribute, $params, $validator) {
                $this->{$attribute} = strtolower($this->{$attribute}) == 'true' ? self::$stack[1] : self::$stack[0];
            }],
            [['appType', 'commonPrice', 'projectName', 'developmentsCount', 'isScratch'], 'safe'],
            [['files'], 'file'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'email' => 'E-mail',
            'phone' => 'Номер телефона',
            'name' => 'Имя',
            'description' => 'Описание проекта',
            'isScratch' => 'Стек',
            'appType' => 'Направление',
            'commonPrice' => 'Общая стоимость',
            'projectName' => 'Проект',
            'developmentsCount' => 'Команда',
        ];
    }

    public function sendEmail()
    {
        $fileList = $this->uploadFiles();

        $subjects = [
            1 => "Codify custom team ({$this->name}, {$this->appType}, {$this->isScratch}).",
            2 => "Codify project team ({$this->name}, {$this->projectName}).",
            3 => "Codify question ({$this->name})."
        ];

        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'layouts/mail-html'],
                ['info' => $this->getHtmlData($fileList)]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['supportName']])
            ->setTo(Yii::$app->params['adminEmail'])
            ->setSubject($subjects[$this->typeForm])
            ->send();
    }

    protected function getHtmlData($fileList = [])
    {
        $html = "";

        foreach (self::$fields[$this->typeForm] as $k => $v) {
            if ($this->$k) {
                if (is_array($this->$k)) {
                    array_walk($this->$k, function(&$val, $key) { $val = "$key ($val)"; });
                    $html .= "$v: " . implode(', ', $this->$k)."<br/><br/>";
                }
                else
                    $html .= "$v: {$this->$k}<br/><br/>";
            }
        }

        if (count($fileList)) {
            $html .= "Файл: " . implode(', ', array_map(function($e) {
                return "<a href='{$e['path']}' target='_blank'>{$e['name']}</a>"; 
            }, $fileList));
        }

        return $html;
    }

    protected function uploadFiles()
    {
        $fileList = [];
        foreach (UploadedFile::getInstancesByName('files') as $file) {
            $baseFile = Yii::getAlias('@webroot') . DIRECTORY_SEPARATOR . 'files' . DIRECTORY_SEPARATOR . $file->baseName;
            if (file_exists($baseFile . '.' . $file->extension)) {
                $num = 1;
                while (file_exists($baseFile . '_' . $num . '.' . $file->extension))
                    $num++;
                $file->saveAs($baseFile . '_' . $num . '.' . $file->extension);
                $fileList[] = ['name' => $file->baseName . '.' . $file->extension, 'path' => Url::base(true) . '/files/' . $file->baseName . '_' . $num . '.' . $file->extension];
            } else {
                $file->saveAs($baseFile . '.' . $file->extension);
                $fileList[] = ['name' => $file->baseName . '.' . $file->extension, 'path' => Url::base(true) . '/files/' . $file->baseName . '.' . $file->extension];
            }
        }
        return $fileList;
    }
}
