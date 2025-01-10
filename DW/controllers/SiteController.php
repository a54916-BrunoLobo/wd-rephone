<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Users;
use app\models\Carrinho;
use app\models\Phones;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\web\UploadedFile;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $user = $model->getUser();

            if ($user) {
                Yii::$app->user->login($user, 3600 * 24 * 30); // Login por 30 dias
                return $this->goBack();
            }
        }

        return $this->render('login', ['model' => $model]);
    }


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        if (!Yii::$app->user->isGuest) {
            Yii::$app->user->logout();
        }
        return $this->goHome(); // Redireciona para a página inicial
    }


    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionRegister()
    {
        $model = new Users();
        $model->scenario = 'register'; // Define o cenário como 'register'

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Usuário registrado com sucesso!');
                return $this->redirect(['site/login']);
            } else {
                Yii::$app->session->setFlash('error', 'Erro ao salvar o usuário.');
            }
        }

        return $this->render('register', ['model' => $model]);
    }




    public function actionCatalogo()
    {
        $query = Phones::find()
            ->joinWith(['color', 'condition', 'ram', 'storage']); // Relaciona tabelas auxiliares
    
        // Palavra-chave da pesquisa
        $keyword = Yii::$app->request->get('search');
        if (!empty($keyword)) {
            $query->andWhere(['or',
                ['like', 'phone_model', $keyword],
                ['like', 'phone_brand', $keyword],
                ['like', 'color.color_name', $keyword],
                ['like', 'condition.condition_name', $keyword]
            ]);
        }
    
        // Filtro de Preço
        $price = Yii::$app->request->get('price');
        if (!empty($price)) {
            $query->andWhere(['<=', 'CAST(phone_price AS DECIMAL(10, 2))', $price]);
        }
    
        // Filtro de RAM
        $rams = Yii::$app->request->get('ram');
        if (!empty($rams)) {
            $query->andWhere(['IN', 'ram.ram_name', $rams]);
        }
    
        // Filtro de Armazenamento
        $storages = Yii::$app->request->get('storage');
        if (!empty($storages)) {
            $query->andWhere(['IN', 'storage.storage_name', $storages]);
        }
    
        // Filtro de Estado (Bateria ou Condição Geral)
        $conditions = Yii::$app->request->get('condition');
        if (!empty($conditions)) {
            $query->andWhere(['IN', 'condition.condition_name', $conditions]);
        }
    
        // Filtro de Cor
        $colors = Yii::$app->request->get('color');
        if (!empty($colors)) {
            $query->andWhere(['IN', 'color.color_name', $colors]);
        }
    
        // Filtro de Câmera Principal
        $cameraOptions = Yii::$app->request->get('camera');
        if (!empty($cameraOptions)) {
            $query->andWhere(['IN', 'phone_pcamera', $cameraOptions]);
        }
    
        // Filtro de Bateria
        $batteryStates = Yii::$app->request->get('battery');
        if (!empty($batteryStates)) {
            $query->andWhere(['IN', 'phone_battery', $batteryStates]);
        }
    
        $phones = $query->all();
    
        return $this->render('catalogo', ['phones' => $phones]);
    }
    

    public function actionGetPhoneDetails($id)
{
    Yii::info("AJAX request received for Phone ID: $id", __METHOD__);
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $phone = Phones::find()
        ->where(['phone_id' => $id])
        ->with(['color', 'condition', 'ram', 'storage'])
        ->asArray()
        ->one();

    if ($phone) {
        return ['success' => true, 'data' => $phone];
    }

    return ['success' => false, 'message' => 'Phone not found'];
}

public function actionComparar()
{
    // Fetch all phones to populate dropdowns
    $phones = Phones::find()->all();

    // Initialize selected phones for comparison
    $selectedPhones = [];

    // Check if the user submitted phone selections
    $request = Yii::$app->request;
    if ($request->isPost) {
        $phoneIds = $request->post('phone_ids', []);

        if (!empty($phoneIds)) {
            $selectedPhones = Phones::find()
                ->where(['phone_id' => $phoneIds])
                ->with(['color', 'condition', 'ram', 'storage'])
                ->all();
        }
    }

    // Render the comparar view with phones and selectedPhones
    return $this->render('comparar', [
        'phones' => $phones,
        'selectedPhones' => $selectedPhones,
    ]);
}

public function actionDet_tele($id)
{
    $phone = Phones::find()
        ->where(['phone_id' => $id])
        ->with(['color', 'condition', 'ram', 'storage']) // Ensure related tables are joined
        ->one();

    if (!$phone) {
        Yii::$app->session->setFlash('error', 'Produto não encontrado.');
        return $this->redirect(['site/catalogo']);
    }

    return $this->render('det_tele', ['phone' => $phone]);
}




    public function actionPerfil()
    {
        $user = Users::findOne(Yii::$app->user->id); // Carrega o utilizador autenticado
        $user->scenario = 'update'; // Define o cenário como 'update'

        if (Yii::$app->request->isPost && $user->load(Yii::$app->request->post()) && $user->validate()) {
            if ($user->save()) {
                Yii::$app->session->setFlash('success', 'Perfil atualizado com sucesso.');
            } else {
                Yii::$app->session->setFlash('error', 'Erro ao atualizar o perfil.');
            }
        }

        return $this->render('perfil', ['user' => $user]);
    }




    public function actionAddToCart()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }
    
        $userId = Yii::$app->user->id; // Obtém o ID do usuário autenticado
        $phoneId = Yii::$app->request->post('phone_id');
        $quantity = Yii::$app->request->post('quantity', 1); // Obtém a quantidade enviada (padrão 1)
    
        if ($phoneId) {
            // Verifica se o item já está no carrinho
            $cartItem = Carrinho::findOne(['users_id' => $userId, 'phones_id' => $phoneId]);
    
            if ($cartItem) {
                // Incrementa a quantidade existente
                $cartItem->quantidade += $quantity;
            } else {
                // Cria um novo item no carrinho
                $cartItem = new Carrinho();
                $cartItem->users_id = $userId;
                $cartItem->phones_id = $phoneId;
                $cartItem->quantidade = $quantity; // Define a quantidade enviada
            }
    
            if ($cartItem->save()) {
                Yii::$app->session->setFlash('success', 'Produto adicionado ao carrinho!');
            } else {
                Yii::$app->session->setFlash('error', 'Erro ao adicionar o produto ao carrinho.');
            }
        } else {
            Yii::$app->session->setFlash('error', 'Nenhum produto selecionado para adicionar.');
        }
    
        return $this->redirect(['site/catalogo']);
    }
    
    

    public function actionCarrinho()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $userId = Yii::$app->user->id;
        $cartItems = Carrinho::find()->where(['users_id' => $userId])->with('phone')->all();

        return $this->render('carrinho', ['cartItems' => $cartItems]);
    }

    public function actionFinalizarCompra()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }
    
        $userId = Yii::$app->user->id; // ID do usuário autenticado
    
        // Busca todos os itens do carrinho do usuário
        $cartItems = Carrinho::find()->where(['users_id' => $userId])->all();
    
        if (empty($cartItems)) {
            // Se o carrinho estiver vazio, redireciona com uma mensagem de erro
            Yii::$app->session->setFlash('error', 'Seu carrinho está vazio. Adicione itens para finalizar a compra.');
            return $this->redirect(['site/carrinho']);
        }
    
        // Processar a compra (exemplo: registrar um pedido, enviar e-mail, etc.)
        // Aqui você pode adicionar lógica adicional, como salvar em uma tabela de pedidos (orders)
    
        // Após processar, limpa o carrinho
        foreach ($cartItems as $item) {
            $item->delete(); // Remove cada item do carrinho
        }
    
        // Define a mensagem de sucesso
        Yii::$app->session->setFlash('success', 'Compra finalizada com sucesso! Obrigado por comprar conosco.');
    
        // Redireciona para a página inicial
        return $this->redirect(['site/index']);
    }
    

    public function actionUploadProfilePicture()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
        // Obtenha o usuário autenticado
        $user = Yii::$app->user->identity;
    
        // Verifique se o usuário está autenticado
        if (Yii::$app->user->isGuest || !$user instanceof \app\models\Users) {
            return ['success' => false, 'message' => 'Usuário não autenticado ou inválido.'];
        }
    
        // Obtenha o arquivo enviado
        $file = UploadedFile::getInstanceByName('profile_picture');
        if (!$file) {
            return ['success' => false, 'message' => 'Nenhum arquivo foi enviado.'];
        }
    
        // Gere o caminho do arquivo
        $fileName = Yii::$app->security->generateRandomString() . '.' . $file->extension;
        $filePath = 'uploads/' . $fileName;
    
        // Salve o arquivo no diretório 'uploads/'
        if ($file->saveAs($filePath)) {
            // Atualize o atributo profile_picture no modelo do usuário
            $user->profile_picture = $fileName; // Apenas o nome do arquivo, para facilitar o acesso posterior
    
            // Salve as alterações no banco de dados
            if ($user->save(false)) { // 'false' desativa a validação (certifique-se de que o modelo está correto)
                return [
                    'success' => true,
                    'profile_picture_url' => Yii::getAlias('@web/' . $filePath),
                    'message' => 'Foto de perfil atualizada com sucesso.'
                ];
            } else {
                // Log de erros caso o salvamento falhe
                Yii::error('Erro ao salvar no banco de dados: ' . print_r($user->getErrors(), true), __METHOD__);
                return ['success' => false, 'message' => 'Erro ao salvar as alterações no banco de dados.'];
            }
        }
    
        // Caso o salvamento do arquivo falhe
        return ['success' => false, 'message' => 'Erro ao salvar o arquivo no servidor.'];
    }
    
    public function actionRemoveFromCart()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }
    
        $cartId = Yii::$app->request->post('cart_id'); // ID do item no carrinho
        $userId = Yii::$app->user->id; // ID do usuário autenticado
    
        if ($cartId) {
            $cartItem = Carrinho::findOne(['carrinho_id' => $cartId, 'users_id' => $userId]);
    
            if ($cartItem) {
                if ($cartItem->quantidade > 1) {
                    // Reduz a quantidade em 1
                    $cartItem->quantidade -= 1;
                    $cartItem->save();
                    Yii::$app->session->setFlash('success', 'Quantidade reduzida no carrinho.');
                } else {
                    // Remove o item do carrinho
                    $cartItem->delete();
                    Yii::$app->session->setFlash('success', 'Item removido do carrinho.');
                }
            } else {
                Yii::$app->session->setFlash('error', 'Item não encontrado no carrinho.');
            }
        } else {
            Yii::$app->session->setFlash('error', 'ID do item inválido.');
        }
    
        return $this->redirect(['site/carrinho']);
    }
    
    public function actionEditPhone($id)
{
    $phone = Phones::findOne($id);

    if (Yii::$app->request->isPost) {
        $phone->load(Yii::$app->request->post());
        $phone->imageFile = UploadedFile::getInstance($phone, 'imageFile');
        if ($phone->upload() && $phone->save()) {
            Yii::$app->session->setFlash('success', 'Telefone atualizado com sucesso!');
        } else {
            Yii::$app->session->setFlash('error', 'Erro ao atualizar telefone.');
        }
    }

    return $this->render('edit_phone', ['phone' => $phone]);
}

public function actionDet_ent()
{
    $cartItems = Yii::$app->request->post('cart_items', []);

    if (empty($cartItems)) {
        Yii::$app->session->setFlash('error', 'Seu carrinho está vazio ou houve um erro ao processar os itens.');
        return $this->redirect(['site/carrinho']);
    }

    // Lógica para processar os itens e exibir a página de detalhes de entrega
    return $this->render('det_ent', ['cartItems' => $cartItems]);
}


}
