<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "condition".
 *
 * @property int $condition_id
 * @property string $condition_name
 *
 * @property Phones[] $phones
 */
class Condition extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'condition';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['condition_id', 'condition_name'], 'required'],
            [['condition_id'], 'integer'],
            [['condition_name'], 'string', 'max' => 45],
            [['condition_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'condition_id' => 'Condition ID',
            'condition_name' => 'Condition Name',
        ];
    }

    /**
     * Gets query for [[Phones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhones()
    {
        return $this->hasMany(Phones::class, ['condition_id' => 'condition_id']);
    }
}
