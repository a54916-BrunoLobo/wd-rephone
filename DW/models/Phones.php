<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "phones".
 *
 * @property int $phone_id
 * @property string $phone_size
 * @property string $phone_price
 * @property string $phone_battery
 * @property string $phone_pcamera
 * @property string $phone_scamera
 * @property string $phone_chip
 * @property string $phone_model
 * @property string $phone_weight
 * @property string $phone_brand
 * @property string $phone_conection
 * @property int $color_id
 * @property int $condition_id
 * @property int $ram_id
 * @property int $storage_id
 *
 * @property BuyHistory[] $buyHistories
 * @property Color $color
 * @property Condition $condition
 * @property Ram $ram
 * @property Storage $storage
 * @property Users[] $users
 */
class Phones extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'phones';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone_id', 'phone_size', 'phone_price', 'phone_battery', 'phone_pcamera', 'phone_scamera', 'phone_chip', 'phone_model', 'phone_weight', 'phone_brand', 'phone_conection', 'color_id', 'condition_id', 'ram_id', 'storage_id'], 'required'],
            [['phone_id', 'color_id', 'condition_id', 'ram_id', 'storage_id'], 'integer'],
            [['phone_size', 'phone_pcamera', 'phone_scamera', 'phone_chip', 'phone_model', 'phone_weight', 'phone_brand', 'phone_conection'], 'string', 'max' => 45],
            [['phone_price', 'phone_battery'], 'string', 'max' => 11],
            [['phone_id'], 'unique'],
            [['color_id'], 'exist', 'skipOnError' => true, 'targetClass' => Color::class, 'targetAttribute' => ['color_id' => 'color_id']],
            [['storage_id'], 'exist', 'skipOnError' => true, 'targetClass' => Storage::class, 'targetAttribute' => ['storage_id' => 'storage_id']],
            [['ram_id'], 'exist', 'skipOnError' => true, 'targetClass' => Ram::class, 'targetAttribute' => ['ram_id' => 'ram_id']],
            [['condition_id'], 'exist', 'skipOnError' => true, 'targetClass' => Condition::class, 'targetAttribute' => ['condition_id' => 'condition_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'phone_id' => 'Phone ID',
            'phone_size' => 'Phone Size',
            'phone_price' => 'Phone Price',
            'phone_battery' => 'Phone Battery',
            'phone_pcamera' => 'Phone Pcamera',
            'phone_scamera' => 'Phone Scamera',
            'phone_chip' => 'Phone Chip',
            'phone_model' => 'Phone Model',
            'phone_weight' => 'Phone Weight',
            'phone_brand' => 'Phone Brand',
            'phone_conection' => 'Phone Conection',
            'color_id' => 'Color ID',
            'condition_id' => 'Condition ID',
            'ram_id' => 'Ram ID',
            'storage_id' => 'Storage ID',
        ];
    }

    // /**
    //  * Gets query for [[BuyHistories]].
    //  *
    //  * @return \yii\db\ActiveQuery
    //  */
    // public function getBuyHistories()
    // {
    //     return $this->hasMany(BuyHistory::class, ['phone_id' => 'phone_id']);
    // }

    /**
     * Gets query for [[Color]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getColor()
    {
        return $this->hasOne(Color::class, ['color_id' => 'color_id']);
    }

    /**
     * Gets query for [[Condition]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCondition()
    {
        return $this->hasOne(Condition::class, ['condition_id' => 'condition_id']);
    }

    /**
     * Gets query for [[Ram]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRam()
    {
        return $this->hasOne(Ram::class, ['ram_id' => 'ram_id']);
    }

    /**
     * Gets query for [[Storage]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStorage()
    {
        return $this->hasOne(Storage::class, ['storage_id' => 'storage_id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(Users::class, ['users_id' => 'user_id'])->viaTable('buy_history', ['phone_id' => 'phone_id']);
    }

    public function getProducts()
    {
        $products = Phones::find()->all();  // Busca todos os registros da tabela 'phones'
        return $products;
    }
}
