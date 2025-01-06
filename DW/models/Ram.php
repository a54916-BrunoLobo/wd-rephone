<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ram".
 *
 * @property int $ram_id
 * @property string $ram_name
 *
 * @property Phones[] $phones
 */
class Ram extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ram';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ram_id', 'ram_name'], 'required'],
            [['ram_id'], 'integer'],
            [['ram_name'], 'string', 'max' => 45],
            [['ram_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'ram_id' => 'Ram ID',
            'ram_name' => 'Ram Name',
        ];
    }

    /**
     * Gets query for [[Phones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhones()
    {
        return $this->hasMany(Phones::class, ['ram_id' => 'ram_id']);
    }
}
