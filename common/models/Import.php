<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "import".
 *
 * @property integer $import_id
 * @property integer $status
 * @property string $created_at
 * @property string $updated_at
 * @property string $started_at
 * @property string $completed_at
 *
 * @property User $createdBy
 * @property User $updatedBy
 */
class Import extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'import';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['status', 'created_at', 'updated_at'], 'required'],
            [['status'], 'integer'],
            [['status_text', 'filename'], 'string'],
            [['created_at', 'updated_at', 'started_at', 'completed_at'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'import_id' => 'Import ID',
            'status' => 'Status',
            'status_text' => 'Status Text',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'started_at' => 'Started At',
            'completed_at' => 'Completed At',
        ];
    }

    const STATUS_QUEUED = 0;
    const STATUS_PROCESSING = 1;
    const STATUS_COMPLETED = 2;
    const STATUS_STOPPED = 3;
    const STATUS_ERROR = 4;
    
    /**
     * @inheritdoc
     */
    public function beforeSave($insert)
    {
        $this->updated_at = time();
        if (isset(Yii::$app->user))
            $user = Yii::$app->user->identity;
        else
            $user = false;
        if ($this->isNewRecord)
        {
            $this->created_at = $this->updated_at;
        }
        
        return parent::beforeSave($insert);
    }
    
    public static function getQueued()
    {
        return self::findOne(['status' => self::STATUS_QUEUED]);
    }
    
    public static function getProcessing()
    {
        return self::findOne(['status' => self::STATUS_PROCESSING]);
    }
    
    public static function queue($json)
    {
        if (self::getQueued() || self::getProcessing()){
            throw new \Exception('Can not queue import');
        }
        //имя импорта
        $filename = "".(new \DateTime('now', new \DateTimeZone('Europe/Moscow')))->format('Y-m-d_H-i-s-M') . ".json";//uniqid(rand())

        if (!file_exists($filename)) {
            file_put_contents(Yii::getAlias('@api') . "/import/" . $filename, $json);
        }

        $import = new Import();
        $import->status = self::STATUS_QUEUED;
        $import->filename = $filename;
        $import->save(false);
        return $import;
    }
    
    public function process()
    {
        if (self::getProcessing())
            throw new \Exception('Can not process import');
        
        $this->status = self::STATUS_PROCESSING;
        $this->started_at = time();
        return $this->save();
    }
    
    public function complete()
    {
        $file = Yii::getAlias('@api') . "/import/" . $this->filename;
        if (file_exists($file) && Yii::$app->params['import.deleteAfter']) {
            unlink($file);
        }

        $this->status = self::STATUS_COMPLETED;
        $this->completed_at = time();
        return $this->save();
    }
    
    public function stop()
    {
        $this->status = self::STATUS_STOPPED;
        $this->completed_at = time();
        return $this->save();
    }
    
    public function error($error = "")
    {
        $this->status = self::STATUS_ERROR;
        $this->completed_at = time();
        if ($error)
            $this->status_text = $error;
        return $this->save();
    }
    
    public static function getLastCompleted()
    {
        return self::find(['status' => self::STATUS_COMPLETED])->orderBy('completed_at DESC')->one();
    }
    
}
