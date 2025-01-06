<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "storage".
 *
 * @property int $storage_id
 * @property string $storage_name
 *
 * @property Phones[] $phones
 */
class Storage extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'storage';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['storage_id', 'storage_name'], 'required'],
            [['storage_id'], 'integer'],
            [['storage_name'], 'string', 'max' => 45],
            [['storage_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'storage_id' => 'Storage ID',
            'storage_name' => 'Storage Name',
        ];
    }

    /**
     * Gets query for [[Phones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhones()
    {
        return $this->hasMany(Phones::class, ['storage_id' => 'storage_id']);
    }
}
