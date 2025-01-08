<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Modelo para a tabela `users`.
 */
class Users extends ActiveRecord implements IdentityInterface
{
    public $user_pwd; // Campo temporário para capturar senha do formulário

    public static function tableName()
    {
        return 'users';
    }

    public function rules()
    {
        return [
            [['username', 'userapelido', 'user_mail', 'user_pwd'], 'required'],
            [['username', 'userapelido', 'user_mail'], 'string', 'max' => 45],
            [['user_pwd'], 'string', 'min' => 6],
            [['user_mail'], 'unique'],
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (!empty($this->user_pwd)) {
                // Gerar hash da senha para salvar no banco
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->user_pwd);
            }
            return true;
        }
        return false;
    }

    public static function findByEmail($email)
    {
        return self::findOne(['user_mail' => $email]);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public static function findIdentity($id)
{
    return static::findOne(['users_id' => $id]);
}

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null; // Implementar caso utilize tokens
    }

    public function getId()
    {
        return $this->users_id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }
}
