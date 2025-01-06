<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "users".
 *
 * @property int $users_id
 * @property string $username
 * @property string $user_pwd
 * @property string $user_mail
 * @property string $user_pnumber
 * @property string $user_city
 * @property string $user_district
 *
 * @property BuyHistory[] $buyHistories
 * @property Phones[] $phones
 */
class Users extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['users_id', 'username', 'user_pwd', 'user_mail', 'user_pnumber', 'user_city', 'user_district'], 'required'],
            [['users_id'], 'integer'],
            [['username', 'user_pwd', 'user_mail', 'user_city', 'user_district'], 'string', 'max' => 45],
            [['user_pnumber'], 'string', 'max' => 9],
            [['username'], 'unique'],
            [['user_mail'], 'unique'],
            [['user_pnumber'], 'unique'],
            [['users_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'users_id' => 'Users ID',
            'username' => 'Username',
            'user_pwd' => 'User Pwd',
            'user_mail' => 'User Mail',
            'user_pnumber' => 'User Pnumber',
            'user_city' => 'User City',
            'user_district' => 'User District',
        ];
    }

    /**
     * Gets query for [[BuyHistories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBuyHistories()
    {
        return $this->hasMany(BuyHistory::class, ['user_id' => 'users_id']);
    }

    /**
     * Gets query for [[Phones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhones()
    {
        return $this->hasMany(Phones::class, ['phone_id' => 'phone_id'])->viaTable('buy_history', ['user_id' => 'users_id']);
    }
}
