<?php


namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Carrinho extends ActiveRecord
{
    public static function tableName()
    {
        return 'carrinho';
    }

    public function rules()
    {
        return [
            [['users_id', 'phones_id', 'quantidade'], 'required'],
            [['users_id', 'phones_id', 'quantidade'], 'integer'],
        ];
    }

    public function getPhone()
    {
        return $this->hasOne(Phones::class, ['phone_id' => 'phones_id']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['users_id' => 'users_id']);
    }
}
