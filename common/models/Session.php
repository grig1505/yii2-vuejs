<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "session".
 *
 * @property string $token
 * @property integer $user_id
 * @property string $created_at
 *
 * @property User $user
 */
class Session extends \yii\db\ActiveRecord
{
    /**
     * @return string
     */
    public static function tableName()
    {
        return '{{session}}';
    }

    /**
     * @return array
     */
    public function rules()
    {
        return [
            /*[['token', 'user_id'], 'required'],
            ['user_id', 'integer'],
            ['token', 'string', 'max' => 50],
            ['user_id', 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'user_id']],*/
        ];
    }

    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ]
        ];
    }

    /**
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'token' => 'Token',
            'user_id' => 'User ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['user_id' => 'user_id']);
    }

    /**
     * @param IdentityInterface $user
     * @return Session
     * @throws \Throwable
     */
    public static function start(IdentityInterface $user)
    {
        self::deleteAll(['user_id' => $user->getId()]);
        $model = new self([
            'user_id' => $user->getId(),
        ]);
        $iterations = 0;
        while (true) {
            try {
                $model->token = Yii::$app->security->generateRandomString(50);
                if ($model->save()) {
                    break;
                }
            } catch (\Exception $e) {
            }
            if (++$iterations > 10) {
                throw new \Throwable('Session start error');
            }
        }
        return $model;
    }
}
