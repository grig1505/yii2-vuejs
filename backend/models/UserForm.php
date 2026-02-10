<?php namespace backend\models;

use common\models\Category;
use common\models\User as CommonUser;
use common\models\UserCategory;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\helpers\ArrayHelper;

/**
 *
 * @property bool $isNewRecord
 */
class UserForm extends Model
{
	/* @var CommonUser */
	public $model;
	public $email;
	public $name;
	public $phone;
	public $additional_number;
	public $company;
	public $country;
	public $city;
	public $group;
	public $type;
	public $status;
	public $category_id = [];
	public $new_password;
	public $user_categories = [];


	public function rules()
	{
		return [
			['email', 'required'],
			[['email', 'name', 'phone', 'additional_number', 'company', 'city', 'new_password'], 'string'],
			['category_id', 'each', 'rule' => ['integer']],
			['user_categories', 'safe'],
			[['country', 'group', 'type', 'status'], 'integer']
		];
	}

	/**
	 * @throws InvalidConfigException
	 */
	public function init()
	{
		parent::init();
		if (!$this->model instanceof CommonUser) {
			throw new InvalidConfigException();
		}

		$this->setAttributes($this->model->getAttributes([
			'email',
			'name',
			'phone',
			'additional_number',
			'company',
			'country',
			'city',
			'group',
			'type',
			'status'
		]));
	}

	/**
	 * @param $data
	 * @return bool
	 * @throws \yii\base\Exception
	 * @throws \Throwable
	 */
	public function process($data)
	{
		$this->loadCategories();

		if (!$this->load($data) || !$this->validate()) {
			return false;
		}

		$this->model->setAttributes([
			'email'             => $this->email,
			'name'              => $this->name,
			'phone'             => preg_replace('/[^0-9]/', '', $this->phone),
			'additional_number' => $this->additional_number,
			'company'           => $this->company,
			'country'           => $this->country,
			'city'              => $this->city,
			'group'             => $this->group,
			'type'              => $this->type,
			'status'            => $this->status,
		]);

		$this->addPassword();

		if (!$this->model->save()) {

			return false;
		}

		$this->linkCategories();
		return true;
	}

	private function loadCategories()
	{
		if (!$this->model || $this->model->isNewRecord) {
			return;
		}

		foreach ($this->model->userCategories as $category) {
			if ($category->manager_id) {
				$this->user_categories[$category->category_id] = [
					'cid' => $category->category_id,
					'uid' => $category->manager_id
				];
			} else {
				$this->category_id[] = $category->category_id;
			}
		}
	}

	/**
	 * @throws \Throwable
	 * @throws \yii\db\StaleObjectException
	 */
	private function linkCategories()
	{
		switch ((int)$this->model->group) {
			case CommonUser::ROLE_MANAGER:
			case CommonUser::ROLE_ADMIN:
				$this->linkManagers();
				return;
			default:
				$this->linkUsers();
				return;
		}
	}

	/**
	 * @throws \Throwable
	 * @throws \yii\db\StaleObjectException
	 */
	private function linkUsers()
	{
		/** @var UserCategory[] $current */
		$current = ArrayHelper::index($this->model->userCategories, 'category_id');
		$new = [];
		foreach ($this->user_categories as $entry) {
			$cid = ArrayHelper::getValue($entry, 'cid');
			$uid = ArrayHelper::getValue($entry, 'uid');

			if (empty($cid) || empty($uid)) {
				continue;
			}

			$category = Category::findOne(['category_id' => $cid]);
			$manager = CommonUser::findOne($uid);
			if ($category === null || $manager === null) {
				continue;
			}

			$new[] = $category->category_id;

			if (isset($current[$category->category_id])) {
				$record = $current[$category->category_id];
			} else {
				$record = new UserCategory([
					'user_id'     => $this->model->id,
					'category_id' => $category->category_id,
				]);
			}

			$record->manager_id = $manager->id;
			$record->save();
			$current[$category->category_id] = $record;
		}

		foreach ($current as $id => $value) {
			if (!in_array($id, $new)) {
				$value->delete();
			}
		}
	}

	private function linkManagers()
	{
		$categories = Category::find()
			->where(['category_id' => $this->category_id])
			->all();

		foreach ($categories as $category) {
			$this->model->link('categories', $category);
		}

		foreach ($this->model->userCategories as $category) {
			if (!in_array($category->category_id, $this->category_id)) {
				$this->model->unlink('categories', $category, true);
			}
		}
	}

	public function getIsNewRecord()
	{
		return $this->model && $this->model->isNewRecord;
	}

	/**
	 * @throws \yii\base\Exception
	 */
	public function addPassword()
	{
		if ($this->model->isNewRecord && empty($this->new_password)) {
			Yii::$app->session->setFlash('error', 'Задайте пароль для нового пользователя');
		}

		if (!empty($this->new_password)) {
			$hash = Yii::$app->security->generatePasswordHash($this->new_password);

			if ($this->model->isNewRecord) {
				$auth_key = Yii::$app->security->generateRandomString(32);
				$this->model->setAttributes([
					'auth_key' => $auth_key,
				]);
			}
			$this->model->setAttributes([
				'password_hash' => $hash,
			]);
		}
	}

	public function getUserCategories()
	{
		return $this->model ? $this->model->userCategories : [];
	}
}