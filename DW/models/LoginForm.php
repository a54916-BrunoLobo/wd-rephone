<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\IdentityInterface;

class LoginForm extends Model
{
    public $user_mail;
    public $user_pwd;

    private $_user = false;

    public function rules()
    {
        return [
            [['user_mail', 'user_pwd'], 'required'],
            ['user_mail', 'email'],
            ['user_pwd', 'validatePassword'],
        ];
    }

    public function beforeSave($insert)
    {
        Yii::info("Antes de salvar: " . print_r($this->attributes, true), __METHOD__);
        if (parent::beforeSave($insert)) {
            if (!empty($this->user_pwd)) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->user_pwd);
            }
            return true;
        }
        return false;
    }
    
    
    public function validatePassword($attribute, $params)
{
    if (!$this->hasErrors()) {
        $user = $this->getUser();

        if (!$user) {
            $this->addError('user_mail', 'Usuário não encontrado.');
        } elseif (!$user->validatePassword($this->user_pwd)) {
            $this->addError($attribute, 'Email ou senha incorretos.');
        }
    }
}

public static function findByEmail($email)
{
    return self::findOne(['user_mail' => $email]);
}


public function getUser()
{
    if ($this->_user === false) {
        Yii::info("Buscando usuário: " . $this->user_mail, __METHOD__);
        $this->_user = Users::findByEmail($this->user_mail);
    }

    return $this->_user;
}



}
