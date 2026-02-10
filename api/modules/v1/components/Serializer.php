<?php

namespace api\modules\v1\components;

use yii\base\Model;
use yii\data\DataProviderInterface;
use yii\data\Pagination;

/**
 * Class Serializer
 */
class Serializer extends \yii\rest\Serializer
{
    /**
     * @var string
     */
    public $collectionEnvelope = 'items';
    /**
     * @var string
     */
    public $filtersEnvelope = 'filters';
    /**
     * @var string
     */
    public $totalCountHeader = 'X-Pagination-Total';
    /**
     * @var string
     */
    public $offsetHeader = 'X-Pagination-Offset';
    /**
     * @var string
     */
    public $limitHeader = 'X-Pagination-Limit';

    /**
     * Serializes a data provider.
     * @param DataProviderInterface $dataProvider
     * @return array the array representation of the data provider.
     */
    protected function serializeDataProvider($dataProvider)
    {
        if ($this->preserveKeys) {
            $models = $dataProvider->getModels();
        } else {
            $models = array_values($dataProvider->getModels());
        }
        $models = $this->serializeModels($models);
        if ($this->request->getIsHead()) {
            return null;
        } elseif ($this->collectionEnvelope === null) {
            return $models;
        }
        $result = [
            $this->collectionEnvelope => $models,
        ];
        if ($dataProvider instanceof ActiveDataProvider) {
            if (isset($dataProvider->filters)) {
                $result[$this->filtersEnvelope] = $dataProvider->filters;
            }
        }
        $pagination = $dataProvider->getPagination();
        if ($pagination !== false) {
            return array_merge($result, $this->serializePagination($pagination));
        }

        return $result;
    }

    /**
     * Serializes a pagination into an array.
     * @param Pagination $pagination
     * @return array the array representation of the pagination
     */
    protected function serializePagination($pagination)
    {
        return [
            'total' => $pagination->totalCount,
            'offset' => $pagination->getOffset(),
            'limit' => $pagination->getLimit(),
        ];
    }

    /**
     * Adds HTTP headers about the pagination to the response.
     * @param Pagination $pagination
     */
    protected function addPaginationHeaders($pagination)
    {
        $this->response->getHeaders()
            ->set($this->totalCountHeader, $pagination->totalCount)
            ->set($this->offsetHeader, $pagination->getOffset())
            ->set($this->limitHeader, $pagination->getLimit());
    }

    /**
     * Serializes the validation errors in a model.
     * @param Model $model
     * @return array the array representation of the errors
     */
    protected function serializeModelErrors($model)
    {
        $this->response->setStatusCode(422, 'Data Validation Failed');
        $result = [];
        foreach ($model->getFirstErrors() as $name => $message) {
            $result["error_message"] = $message;
            $result[$name] = $message;
        }
        return $result;
    }
}