<?php

namespace backend\controllers;

 
use Yii;
use yii\web\Controller;
use common\models\User;
/**
 * ProductController implements the CRUD actions for Product model.
 */
class MainController extends Controller
{
 
    public $admin;
    public $manager;
    public $user;
        
    public function __construct($id, $module, array $config = [])
    {
        $constanta = new User();
        $this->admin = $constanta->showroleadmin();
        $this->manager = $constanta->showrolemanager();
        $this->user = $constanta->showroleuser();
        
        parent::__construct($id, $module, $config);
    }

    /**
     * Логирует действие пользователя с id 2 или 679 в файл
     * @param string $action Действие (create, update, delete)
     * @param int|null $recordId ID записи (если есть)
     * @param string|null $recordName Название записи (если есть)
     */
    protected function logUserAction($action, $recordId = null, $recordName = null)
    {
        $userId = Yii::$app->user->identity ? Yii::$app->user->identity->id : null;
        
        // Логируем только для пользователей с id 2 и 857
        if (!in_array($userId, [2, 3])) {
            return;
        }
        
        $controllerName = $this->id;
        $logDir = Yii::getAlias('@runtime/logs');
        $logFile = $logDir . '/user_actions.log';
        
        // Создаем директорию, если её нет
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $date = date('Y-m-d H:i:s');
        
        // Получаем IP адрес пользователя
        $userIP = Yii::$app->request->userIP ?: Yii::$app->request->remoteIP ?: 'unknown';
        
        // Получаем hostname компьютера
        $hostname = gethostname() ?: ($_SERVER['COMPUTERNAME'] ?? $_SERVER['HOSTNAME'] ?? 'unknown');
        
        // Формируем информацию о записи
        $recordInfo = '';
        if ($recordId) {
            $recordInfo .= " | Record ID: {$recordId}";
            
            // Генерируем ссылку на запись
            $url = Yii::$app->urlManager->createAbsoluteUrl([$controllerName . '/update', 'id' => $recordId]);
            $recordInfo .= " | URL: {$url}";
        }
        
        // Добавляем название записи, если есть
        if ($recordName) {
            $recordInfo .= " | Name: {$recordName}";
        }
        
        $logMessage = "[{$date}] User ID: {$userId} | IP: {$userIP} | Hostname: {$hostname} | Controller: {$controllerName} | Action: {$action}{$recordInfo}" . PHP_EOL;
        
        file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
    }

}
