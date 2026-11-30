<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront;

class HttpStoreComponentView extends \views\HttpComponentView {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_HttpStoreComponentView = false;

    public static function jclinit() {
        if (self::$jci_HttpStoreComponentView) {
            return;
        }
        self::$jci_HttpStoreComponentView = true;
    }

    public function initFields_HttpStoreComponentView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_HttpStoreComponentView_1($transformInfoInterface) {
        $this->jinit_HttpComponentView_1($transformInfoInterface);
        $this->initFields_HttpStoreComponentView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->setTransformDocumentInterface_1(\org\allbinary\logic\visual\transform\data\TransformStoreDocumentFactory::getInstance_2($this->getPageContext_0(), $this->getWeblisketSession_0()));
        return $this;
    }
    public function view_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, 'view');
            }
            $this->toXmlDoc_0();
            $success = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->getDoc_0());
            $result = (new \org\allbinary\logic\visual\transform\StoreTransformer())->jinit_StoreTransformer_2($this->abeClientInformation, $this->getTransformInfoInterface_0())->translate_1($success);
            return $result;
        } catch (\Throwable $jxN70474) {
            $jcN70474 = \JR::caught($jxN70474);
            if (($jcN70474 instanceof \java\lang\Exception)) {
                $e = $jcN70474;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70474;
            }
        }
    }
}

\views\business\context\modules\storefront\HttpStoreComponentView::jclinit();

