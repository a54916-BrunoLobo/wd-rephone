<?php

namespace app\models;

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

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
            [['username', 'userapelido', 'user_mail'], 'required'], // Sempre obrigatório
            ['user_mail', 'email'], // Validar formato do e-mail
            ['user_mail', 'unique'], // Garantir e-mails únicos
            ['profile_picture', 'string', 'max' => 255],
    
            // Regras para 'user_pwd'
            ['user_pwd', 'required', 'on' => 'register', 'message' => 'Por favor, insira uma senha.'], // Obrigatório no registro
            ['user_pwd', 'string', 'min' => 6], // Senha deve ter pelo menos 6 caracteres (sempre)
        ];
    }
    
    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['register'] = ['username', 'userapelido', 'user_mail', 'user_pwd'];
        $scenarios['update'] = ['username', 'userapelido', 'user_mail', 'user_pwd']; // Senha opcional
        return $scenarios;
    }
    
    

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Apenas gerar o hash da senha se a senha estiver preenchida
            if (!empty($this->user_pwd)) {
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
        Yii::info("Validando senha: " . $password, __METHOD__);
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
