<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\data;

class TransformStoreDocument extends \org\allbinary\logic\visual\transform\data\TransformHttpRequestDocument {
    public $logUtil = null;
    public static $jci_TransformStoreDocument = false;

    public static function jclinit() {
        if (self::$jci_TransformStoreDocument) {
            return;
        }
        self::$jci_TransformStoreDocument = true;
    }

    public function initFields_TransformStoreDocument() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TransformStoreDocument_2($pageContext, $weblisketSession) {
        $this->jinit_TransformHttpRequestDocument_2($pageContext, $weblisketSession);
        $this->initFields_TransformStoreDocument();
        try {
            $storeName = $weblisketSession->getStoreName_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Using Session StoreName: ' . \JR::s($storeName)), $this, $this->commonStrings->CONSTRUCTOR);
            }
            $this->getBaseNode_0()->appendChild_1(\org\allbinary\business\context\modules\storefront\StoreFrontViewFactory::getInstance_1($storeName)->toXmlNode_1($this->getDoc_0()));
            $this->getBaseNode_0()->appendChild_1((new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($pageContext->getRequest_0())->toXmlNode_1($this->getDoc_0()));
        } catch (\Throwable $jxN70174) {
            $jcN70174 = \JR::caught($jxN70174);
            if (($jcN70174 instanceof \java\lang\Exception)) {
                $e = $jcN70174;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70174;
            }
        }
        return $this;
    }
    public function jinit_TransformStoreDocument_1($searchRequest) {
        $this->jinit_TransformHttpRequestDocument_1($searchRequest);
        $this->initFields_TransformStoreDocument();
        try {
            $this->getBaseNode_0()->appendChild_1(\org\allbinary\business\context\modules\storefront\StoreFrontViewFactory::getInstance_1($searchRequest->getStoreFront_0()->getName_0())->toXmlNode_1($this->getDoc_0()));
            $this->getBaseNode_0()->appendChild_1($searchRequest->getParams_0()->getParamsNode_1($this->getDoc_0()));
        } catch (\Throwable $jxN70800) {
            $jcN70800 = \JR::caught($jxN70800);
            if (($jcN70800 instanceof \java\lang\Exception)) {
                $e = $jcN70800;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70800;
            }
        }
        return $this;
    }
}

\org\allbinary\logic\visual\transform\data\TransformStoreDocument::jclinit();

