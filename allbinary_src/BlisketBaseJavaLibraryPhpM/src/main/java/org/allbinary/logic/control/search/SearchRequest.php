<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\search;

class SearchRequest extends \org\allbinary\business\context\AbContext {
    public $xslFile = null;
    public $pageName = null;
    public $contentType = null;
    public $searchParams = null;
    public $storeFront = null;
    public static $jci_SearchRequest = false;

    public static function jclinit() {
        if (self::$jci_SearchRequest) {
            return;
        }
        self::$jci_SearchRequest = true;
    }

    public function initFields_SearchRequest() {
        return $this;
    }
    public function jinit_SearchRequest_6($storeFront, $searchParams, $xslFile, $contentType, $propertiesHashMap, $pageContext) {
        $this->jinit_AbContext_2($propertiesHashMap, $pageContext);
        $this->initFields_SearchRequest();
        $this->storeFront = $storeFront;
        $this->searchParams = $searchParams;
        $this->xslFile = $xslFile;
        $this->pageName = $this->pageName;
        $this->contentType = $contentType;
        return $this;
    }
    public function setStoreFront_1($storeFront) {
        $this->storeFront = $storeFront;
    }
    public function setParams_1($searchParams) {
        $this->searchParams = $searchParams;
    }
    public function setXslFile_1($value) {
        $this->xslFile = $value;
    }
    public function setFileBaseName_1($value) {
        $this->pageName = $value;
    }
    public function setContentType_1($value) {
        $this->contentType = $value;
    }
    public function getStoreFront_0() {
        return $this->storeFront;
    }
    public function getParams_0() {
        return $this->searchParams;
    }
    public function getXslFile_0() {
        return $this->xslFile;
    }
    public function getFileBaseName_0() {
        return $this->pageName;
    }
    public function getContentType_0() {
        return $this->contentType;
    }
    public function getFileBaseNameNode_1($document) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\control\search\SearchData::$FILENAME, $this->getFileBaseName_0());
    }
}

\org\allbinary\logic\control\search\SearchRequest::jclinit();

