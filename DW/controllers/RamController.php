<?php

namespace app\controllers;

use app\models\Ram;
use app\models\RamSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * RamController implements the CRUD actions for Ram model.
 */
class RamController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Ram models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new RamSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Ram model.
     * @param int $ram_id Ram ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($ram_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($ram_id),
        ]);
    }

    /**
     * Creates a new Ram model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Ram();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'ram_id' => $model->ram_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Ram model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $ram_id Ram ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($ram_id)
    {
        $model = $this->findModel($ram_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'ram_id' => $model->ram_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Ram model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $ram_id Ram ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($ram_id)
    {
        $this->findModel($ram_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Ram model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $ram_id Ram ID
     * @return Ram the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($ram_id)
    {
        if (($model = Ram::findOne(['ram_id' => $ram_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
