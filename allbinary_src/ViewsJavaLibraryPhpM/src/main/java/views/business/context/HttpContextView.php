<?php
// Generated Code Do Not Modify
namespace views\business\context;

class HttpContextView extends \views\HttpComponentView {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_HttpContextView = false;

    public static function jclinit() {
        if (self::$jci_HttpContextView) {
            return;
        }
        self::$jci_HttpContextView = true;
    }

    public function initFields_HttpContextView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_HttpContextView_1($transformInfoInterface) {
        $this->jinit_HttpComponentView_1($transformInfoInterface);
        $this->initFields_HttpContextView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->setTransformDocumentInterface_1(\org\allbinary\logic\visual\transform\data\TransformHttpRequestDocumentFactory::getInstance_2($this->getPageContext_0(), $this->getWeblisketSession_0()));
        return $this;
    }
    public function view_0() {
        try {
            $this->toXmlDoc_0();
            $success = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->getDoc_0());
            $result = (new \org\allbinary\logic\visual\transform\ContextTransformer())->jinit_ContextTransformer_2($this->abeClientInformation, $this->getTransformInfoInterface_0())->translate_1($success);
            return $result;
        } catch (\Throwable $jxN70458) {
            $jcN70458 = \JR::caught($jxN70458);
            if (($jcN70458 instanceof \java\lang\Exception)) {
                $e = $jcN70458;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70458;
            }
        }
    }
}

\views\business\context\HttpContextView::jclinit();

