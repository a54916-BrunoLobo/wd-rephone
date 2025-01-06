<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "buy_history".
 *
 * @property int $user_id
 * @property int $phone_id
 *
 * @property Phones $phone
 * @property Users $user
 */
class BuyHistory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'buy_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'phone_id'], 'required'],
            [['user_id', 'phone_id'], 'integer'],
            [['user_id', 'phone_id'], 'unique', 'targetAttribute' => ['user_id', 'phone_id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'users_id']],
            [['phone_id'], 'exist', 'skipOnError' => true, 'targetClass' => Phones::class, 'targetAttribute' => ['phone_id' => 'phone_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'User ID',
            'phone_id' => 'Phone ID',
        ];
    }

    /**
     * Gets query for [[Phone]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhone()
    {
        return $this->hasOne(Phones::class, ['phone_id' => 'phone_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['users_id' => 'user_id']);
    }
}
