<?php
namespace common\models\libro;

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * This is the model class for table "Contenuto".
 *

 * @property int	$IdContenuto,

 * @property string|null	$TitoloContenuto,

 * @property string|null	$DescContenuto,

 * @property int	$Pagina,

 * @property string|null	$NotaContenuto,

 * @property int	$IdLibro,

 */

class Contenuto extends \common\models\BaseModel
{
	public $bool_columns = [];
	public $number_columns = ['IdContenuto','Pagina','IdLibro'];
	public $datetime_columns = [];
	public $auto_increment_cols = [ ];
	
	public static function tableName()
    {
        return 'contenuto';
    }
	
    public function rules()
    {
        return [
			[['IdContenuto','Pagina','IdLibro'], 'filter','filter' => fn($v) => is_string($v) ? str_replace('.', '', $v) : $v],
			[[], 'boolean','trueValue'=>'-1'],
			[['TitoloContenuto'],'string','max' => 200],
			[['DescContenuto'],'string','max' => 1000],
			[['NotaContenuto'],'string','max' => 500],
			[[], 'safe'],
			//['DtFineTess', 'compare', 'compareAttribute' => 'DtInizioTess', 'operator' => '>=','enableClientValidation'=>false],
			//[['CdRuolo','IdSocieta','IdSoggetto','DtInizioTess'], 'required'],

        ];
    }	
	
    public function attributeLabels()
    {
        return [
	
			'IdContenuto' => 'Id Contenuto',
	
			'TitoloContenuto' => 'Titolo Contenuto',
	
			'DescContenuto' => 'Desc Contenuto',
	
			'Pagina' => 'Pagina',
	
			'NotaContenuto' => 'Nota Contenuto',
	
			'IdLibro' => 'Id Libro',
	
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
        return $this->hasMany(\common\models\libro\LibroTag::class,  ['IdContenuto' => 'IdContenuto']);
    }    

    /**
     * Gets query for [[LibroTag]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTomo()
    {
        return $this->hasOne(\common\models\libro\Tomo::class,  ['IdLibro' => 'IdLibro']);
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

