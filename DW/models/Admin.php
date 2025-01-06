<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "admin".
 *
 * @property int $admin_id
 * @property string $admin_pwd
 * @property string $admin_mail
 */
class Admin extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'admin';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['admin_id', 'admin_pwd', 'admin_mail'], 'required'],
            [['admin_id'], 'integer'],
            [['admin_pwd', 'admin_mail'], 'string', 'max' => 45],
            [['admin_mail'], 'unique'],
            [['admin_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'admin_id' => 'Admin ID',
            'admin_pwd' => 'Admin Pwd',
            'admin_mail' => 'Admin Mail',
        ];
    }
}
