<?php namespace frontend\components\web;

use DOMDocument;
use DOMElement;

class XmlResponseFormatter extends \yii\web\XmlResponseFormatter
{
	public $rootNamespace;

	public function format($response)
	{
		$charset = $this->encoding === null ? $response->charset : $this->encoding;
		if (stripos($this->contentType, 'charset') === false) {
			$this->contentType .= '; charset=' . $charset;
		}
		$response->getHeaders()->set('Content-Type', $this->contentType);
		if ($response->data !== null) {
			$dom = new DOMDocument($this->version, $charset);
			if (!empty($this->rootTag)) {
				$root = $dom->createElement($this->rootTag);
				if (!empty($this->rootNamespace)) {
					$root->setAttribute('xmlns', $this->rootNamespace);
				}
				$dom->appendChild($root);
				$this->buildXml($root, $response->data);
			} else {
				$this->buildXml($dom, $response->data);
			}
			$response->content = $dom->saveXML();
		}
	}
}