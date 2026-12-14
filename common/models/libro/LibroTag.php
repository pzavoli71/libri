<?php
namespace common\models\libro;

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * This is the model class for table "LibroTag".
 *

 * @property int	$IdLibrotag,

 * @property int	$IdTag,

 * @property int	$IdLibro,

 * @property int	$IdContenuto,

 */

class LibroTag extends \common\models\BaseModel
{
	public $bool_columns = [];
	public $number_columns = ['IdLibrotag','IdTag','IdLibro','IdContenuto'];
	public $datetime_columns = [];
	public $auto_increment_cols = [ ];
	
	public static function tableName()
    {
        return 'librotag';
    }
	
    public function rules()
    {
        return [
			[['IdLibrotag','IdTag','IdLibro','IdContenuto'], 'filter'],
			['filter' => fn($v) => is_string($v) ? str_replace('.', '', $v) : $v],
			[[], 'boolean','trueValue'=>'-1'],
			[[], 'safe'],
			//['DtFineTess', 'compare', 'compareAttribute' => 'DtInizioTess', 'operator' => '>=','enableClientValidation'=>false],
			//[['CdRuolo','IdSocieta','IdSoggetto','DtInizioTess'], 'required'],

        ];
    }	
	
    public function attributeLabels()
    {
        return [
	
			'IdLibrotag' => 'Id Librotag',
	
			'IdTag' => 'Id Tag',
	
			'IdLibro' => 'Id Libro',
	
			'IdContenuto' => 'Id Contenuto',
	
            'ultagg' => 'Ultagg',
            'utente' => 'Utente',
        ];
    }	


    /**
     * Gets query for [[Tomo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTomo()
    {
        return $this->hasOne(\common\models\libro\Tomo::class,  ['IdLibro' => 'IdLibro']);
    }    

    /**
     * Gets query for [[Contenuto]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getContenuto()
    {
        return $this->hasOne(\common\models\libro\Contenuto::class,  ['IdContenuto' => 'IdContenuto']);
    }    

    /**
     * Gets query for [[Tomo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTag()
    {
        return $this->hasOne(\common\models\libro\Tag::class,  ['IdTag' => 'IdTag']);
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

