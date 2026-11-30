<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\search;

class TableSearchRequest extends \java\lang\Object_ {
    public $xslFile = null;
    public $pageName = null;
    public $contentType = null;
    public $keywords = null;
    public $searchParams = null;
    public static $jci_TableSearchRequest = false;

    public static function jclinit() {
        if (self::$jci_TableSearchRequest) {
            return;
        }
        self::$jci_TableSearchRequest = true;
    }

    public function initFields_TableSearchRequest() {
        return $this;
    }
    public function jinit_TableSearchRequest_4($keywords, $searchParams, $xslFile, $contentType) {
        $this->jinit_Object_0();
        $this->initFields_TableSearchRequest();
        $this->keywords = $keywords;
        $this->searchParams = $searchParams;
        $this->xslFile = $xslFile;
        $this->pageName = $this->pageName;
        $this->contentType = $contentType;
        return $this;
    }
    public function setKeywords_1($value) {
        $this->keywords = $value;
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
    public function getKeywords_0() {
        return $this->keywords;
    }
    public function getParams_0() {
        return $this->searchParams;
    }
    public function getXslFile_0() {
        $path = ((\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH)) . \JR::s($this->xslFile));
        return $path;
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

\org\allbinary\logic\control\search\TableSearchRequest::jclinit();

