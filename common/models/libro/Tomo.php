<?php
namespace common\models\libro;

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * This is the model class for table "Tomo".
 *

 * @property int	$IdLibro,

 * @property string|null	$TitoloLibro,

 * @property string|null	$DescLibro,

 * @property int	$AnnoLibro,

 * @property int	$MeseLibro,

 * @property string|null	$NumeroRivista,

 * @property int	$NumeroVolume,

 * @property int	$IdCollana,

 * @property int	$TpLibro,

 */

class Tomo extends \common\models\BaseModel
{
	public $bool_columns = [];
	public $number_columns = ['IdLibro','AnnoLibro','MeseLibro','NumeroVolume','IdCollana','TpLibro'];
	public $datetime_columns = [];
	public $auto_increment_cols = [ ];
	
	public static function tableName()
    {
        return 'tomo';
    }
	
    public function rules()
    {
        return [
			[['IdLibro','AnnoLibro','MeseLibro','NumeroVolume','IdCollana','TpLibro'], 'integer'],
			[[], 'boolean','trueValue'=>'-1'],
			[['TitoloLibro'],'string','max' => 100],
			[['DescLibro'],'string','max' => 1000],
			[['NumeroRivista'],'string','max' => 10],

			[[], 'safe'],
			//['DtFineTess', 'compare', 'compareAttribute' => 'DtInizioTess', 'operator' => '>=','enableClientValidation'=>false],
			//[['CdRuolo','IdSocieta','IdSoggetto','DtInizioTess'], 'required'],

        ];
    }	
	
    public function attributeLabels()
    {
        return [
	
			'IdLibro' => 'Id Libro',
	
			'TitoloLibro' => 'Titolo Libro',
	
			'DescLibro' => 'Desc Libro',
	
			'AnnoLibro' => 'Anno Libro',
	
			'MeseLibro' => 'Mese Libro',
	
			'NumeroRivista' => 'Numero Rivista',
	
			'NumeroVolume' => 'Numero Volume',
	
			'IdCollana' => 'Id Collana',
	
			'TpLibro' => 'Tp Libro',
	
            'ultagg' => 'Ultagg',
            'utente' => 'Utente',
        ];
    }	


    /**
     * Gets query for [[Contenuto]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getContenuto()
    {
        return $this->hasMany(\common\models\libro\Contenuto::class,  ['IdLibro' => 'IdLibro'])
            ->orderBy(['Pagina' => SORT_ASC]);
    }

    /**
     * Gets query for [[LibroTag]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLibrotag()
    {
        return $this->hasMany(\common\models\libro\LibroTag::class,  ['IdLibro' => 'IdLibro'])->orderBy('librotag.IdTag');
    }    

    /**
     * Gets query for [[Collana]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCollana()
    {
        return $this->hasOne(\common\models\libro\Collana::class,  ['IdCollana' => 'IdCollana']);
    }    

    /**
     * Gets query for [[TipoLibro]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTipolibro()
    {
        return $this->hasOne(\common\models\libro\TipoLibro::class,  ['TpLibro' => 'TpLibro',]);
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

