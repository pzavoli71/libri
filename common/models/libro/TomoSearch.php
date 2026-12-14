<?php
namespace common\models\libro;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\libro\Tomo;

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * This is the model class for searching Tomo.
 */

class TomoSearch extends Tomo
{
    public $ContenutoSearch = "";
    public $TagSearch = "";
    
    public static function tableName()
    {
        return 'tomo';
    }
	
    public function rules()
    {
        return [
			[['IdLibro','AnnoLibro','MeseLibro','NumeroVolume','IdCollana','TpLibro'], 'integer'],
			[['TitoloLibro','ContenutoSearch','TagSearch'],'string','max' => 100],
			[['DescLibro'],'string','max' => 1000],
			[['NumeroRivista'],'string','max' => 10],
			[['ContenutoSearch','TagSearch'], 'safe'],
        ];
    }	
	
    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }
	
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        // NB: niente join su relazioni uno-a-molti qui. La ricerca su contenuto/tag
        // viene fatta con sottoquery sugli IdLibro (vedi sotto): cosi' la query
        // paginata resta una riga per rivista, senza moltiplicazione delle righe,
        // senza bisogno di GROUP BY e senza l'ORDER BY ereditato dalle relazioni
        // (es. librotag->orderBy('librotag.IdTag')) che rompeva only_full_group_by.
        $query = Tomo::find();
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'IdLibro'=>$this->IdLibro
        ]);
        $query->andFilterWhere([
            'IdCollana'=>$this->IdCollana
        ]);        
        $query->andFilterWhere([
            'TpLibro'=>$this->TpLibro
        ]);
        $query->andFilterWhere([
            'NumeroRivista'=>$this->NumeroRivista
        ]);    
        if (!empty($params['TomoSearch']['ContenutoSearch'])) {
            // Riviste che hanno ALMENO un contenuto che soddisfa la ricerca
            $subContenuto = (new \yii\db\Query())
                ->select('contenuto.IdLibro')
                ->from('contenuto')
                ->where(['or',
                    ['like','contenuto.DescContenuto',$params['TomoSearch']['ContenutoSearch']],
                    ['like','contenuto.NotaContenuto',$params['TomoSearch']['ContenutoSearch']],
                ]);
            $query->andWhere(['tomo.IdLibro' => $subContenuto]);
        }
        if (!empty($params['TomoSearch']['TagSearch'])) {
            // Riviste che hanno ALMENO un tag che soddisfa la ricerca
            $subTag = (new \yii\db\Query())
                ->select('librotag.IdLibro')
                ->from('librotag')
                ->innerJoin('tag', 'tag.IdTag = librotag.IdTag')
                ->where(['like','tag.NomeTag',$params['TomoSearch']['TagSearch']]);
            $query->andWhere(['tomo.IdLibro' => $subTag]);
        }
        $query->orderBy(['numerorivista' => SORT_ASC, 'tomo.IdLibro' => SORT_ASC]);
        /*$query->andFilterWhere(['like', 'DescObiettivo', $this->DescObiettivo])
            ->andFilterWhere(['like', 'NotaObiettivo', $this->NotaObiettivo])
            ->andFilterWhere(['like', 'utente', $this->utente]);
            */
        return $dataProvider;
    }	


    /**
     * Gets query for [[Contenuto]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function searchContenuto($params, $id)
    {
        $query = Tomo::find()->joinWith('contenuto')->where('tomo.IdLibro=' . $id); // domandaquiz.domanda
        // add conditions that should always apply here
        $query->orderBy(['Pagina' => SORT_ASC]);                
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 30,
            ]            
        ]);
        $this->load($params);
        
        //if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
         //   return $dataProvider;
        //}

        /*if ( !empty($this->DtFineRicerca)) {
            $query->andWhere(['<=','DtCreazioneTest',$this->DtFineRicerca]);
        }*/

        // grid filtering conditions
        /*$query->andFilterWhere([
            'IdQuiz' => $id, //$params->expandRowKey, //$this->expandRowInd, //IdQuiz,
        ]);	*/	
        /*$query->andFilterWhere(['like', 'DescObiettivo', $this->DescObiettivo])
            ->andFilterWhere(['like', 'NotaObiettivo', $this->NotaObiettivo])
            ->andFilterWhere(['like', 'utente', $this->utente]);
		*/
		return $dataProvider;
    }    

    /**
     * Gets query for [[LibroTag]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function searchLibrotag($params, $id)
    {
		$query = Tomo::find()->with('librotag')->where('IdLibro=' . $id); // domandaquiz.domanda
		// add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 30,
            ]            
        ]);
        $this->load($params);

        //if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
         //   return $dataProvider;
        //}

        /*if ( !empty($this->DtFineRicerca)) {
            $query->andWhere(['<=','DtCreazioneTest',$this->DtFineRicerca]);
        }*/

        // grid filtering conditions
        /*$query->andFilterWhere([
            'IdQuiz' => $id, //$params->expandRowKey, //$this->expandRowInd, //IdQuiz,
        ]);	*/	
        /*$query->andFilterWhere(['like', 'DescObiettivo', $this->DescObiettivo])
            ->andFilterWhere(['like', 'NotaObiettivo', $this->NotaObiettivo])
            ->andFilterWhere(['like', 'utente', $this->utente]);
		*/
		return $dataProvider;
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


}

