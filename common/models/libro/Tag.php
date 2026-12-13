<?php
namespace common\models\libro;

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * This is the model class for table "Tag".
 *

 * @property int	$IdTag,

 * @property string|null	$NomeTag,

 * @property int	$TpTag,

 * @property int	$TpArgomento,

 */

class Tag extends \common\models\BaseModel
{
	public $bool_columns = [];
	public $number_columns = ['IdTag','TpTag','TpArgomento'];
	public $datetime_columns = [];
	public $auto_increment_cols = [ ];
	
	public static function tableName()
    {
        return 'Tag';
    }
	
    public function rules()
    {
        return [
			[['IdTag','TpTag','TpArgomento'], 'filter'],
			['filter' => fn($v) => is_string($v) ? str_replace('.', '', $v) : $v],
			[[], 'boolean','trueValue'=>'-1'],
			[['NomeTag'],'string','max' => 50],
			[[], 'safe'],
			//['DtFineTess', 'compare', 'compareAttribute' => 'DtInizioTess', 'operator' => '>=','enableClientValidation'=>false],
			//[['CdRuolo','IdSocieta','IdSoggetto','DtInizioTess'], 'required'],

        ];
    }	
	
    public function attributeLabels()
    {
        return [
	
			'IdTag' => 'Id Tag',
	
			'NomeTag' => 'Nome Tag',
	
			'TpTag' => 'Tp Tag',
	
			'TpArgomento' => 'Tp Argomento',
	
            'ultagg' => 'Ultagg',
            'utente' => 'Utente',
        ];
    }	


    /**
     * Gets query for [[LibroTag]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLibrotag()
    {
        return $this->hasMany(\common\models\libro\LibroTag::class,  ['IdTag' => 'IdTag']);
    }    

    /**
     * Gets query for [[TipoTag]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTipotag()
    {
        return $this->hasOne(\common\models\libro\TipoTag::class,  ['TpTag' => 'TpTag',]);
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

