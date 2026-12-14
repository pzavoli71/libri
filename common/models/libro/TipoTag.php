<?php
namespace common\models\libro;

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * This is the model class for table "TipoTag".
 *

 * @property int	$TpTag,

 * @property string|null	$DsTipoTag,

 * @property int	$TpArgomento,

 */

class TipoTag extends \common\models\BaseModel
{
	public $bool_columns = [];
	public $number_columns = ['TpTag','TpArgomento'];
	public $datetime_columns = [];
	public $auto_increment_cols = ['TpTag' ];
	
	public static function tableName()
    {
        return 'tipotag';
    }
	
    public function rules()
    {
        return [
			[['TpTag','TpArgomento'], 'integer'],
			[[], 'boolean','trueValue'=>'-1'],
			[['DsTipoTag'],'string','max' => 50],
			[[], 'safe'],
			//['DtFineTess', 'compare', 'compareAttribute' => 'DtInizioTess', 'operator' => '>=','enableClientValidation'=>false],
			//[['CdRuolo','IdSocieta','IdSoggetto','DtInizioTess'], 'required'],

        ];
    }	
	
    public function attributeLabels()
    {
        return [
	
			'TpTag' => 'Tp Tag',
	
			'DsTipoTag' => 'Ds TipoTag',
	
			'TpArgomento' => 'Tp Argomento',
	
            'ultagg' => 'Ultagg',
            'utente' => 'Utente',
        ];
    }	


    /**
     * Gets query for [[Tag]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTag()
    {
        return $this->hasMany(\common\models\libro\Tag::class,  ['' => '']);
    }    

    /**
     * Gets query for [[TipoArgomento]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTipoargomento()
    {
        return $this->hasOne(\common\models\libro\TipoArgomento::class,  ['TpArgomento' => 'TpArgomento',]);
    }    



    public function afterSave($insert, $changedAttributes) {
        parent::afterSave($insert, $changedAttributes);
        if ( !$insert) 
            return true;
        
        // Aggiungo anche il gruppo per questo utente
        //$zutgr = new zutgr();
        //$zutgr->id = $this->id;
        //$zutgr->idgruppo = 1;
        
        //if ( $zutgr->save())
        //    return true;
        //return false;
		return true;
    }

}

