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


    public function getUser()
{
    if ($this->_user === false) {
        $this->_user = Users::findByEmail($this->user_mail);
    }

    return $this->_user;
}

}
