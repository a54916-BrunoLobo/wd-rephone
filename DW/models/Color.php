<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "color".
 *
 * @property int $color_id
 * @property string $color_name
 *
 * @property Phones[] $phones
 */
class Color extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'color';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['color_id', 'color_name'], 'required'],
            [['color_id'], 'integer'],
            [['color_name'], 'string', 'max' => 45],
            [['color_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'color_id' => 'Color ID',
            'color_name' => 'Color Name',
        ];
    }

    /**
     * Gets query for [[Phones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhones()
    {
        return $this->hasMany(Phones::class, ['color_id' => 'color_id']);
    }
}
