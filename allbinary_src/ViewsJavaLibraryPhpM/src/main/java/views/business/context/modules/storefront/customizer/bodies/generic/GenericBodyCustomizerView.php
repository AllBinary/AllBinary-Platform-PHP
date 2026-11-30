<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\bodies\generic;

class GenericBodyCustomizerView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $body = null;
    public static $jci_GenericBodyCustomizerView = false;
    public static $NAME = 'None';

    public static function jclinit() {
        if (self::$jci_GenericBodyCustomizerView) {
            return;
        }
        self::$jci_GenericBodyCustomizerView = true;
    }

    public function initFields_GenericBodyCustomizerView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GenericBodyCustomizerView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_GenericBodyCustomizerView();
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this->body);
        $this->addDomNodeInterface_1($this);
    }
    public function toXmlNode_1($document) {
        $pageName = \org\allbinary\logic\visual\transform\template\util\TransformTemplateCustomizerUtil::getInstance_0()->getPageNameHack_2($this->getTransformInfoInterface_0()->getName_0(), $this->getWeblisketSession_0()->getStoreName_0());
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($pageName)) {
            $pageName = self::$NAME;
        }
        return \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\page\PageData::getInstance_0()->NAME, $pageName);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            $success = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->getDoc_0());
            $result = (new \org\allbinary\logic\visual\transform\StoreTransformer())->jinit_StoreTransformer_2($this->abeClientInformation, $this->getTransformInfoInterface_0())->translate_1($success);
            return \org\apache\commons\lang3\StringEscapeUtils::unescapeHtml3_1($result);
        } catch (\Throwable $jxN72052) {
            $jcN72052 = \JR::caught($jxN72052);
            if (($jcN72052 instanceof \java\lang\Exception)) {
                $e = $jcN72052;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN72052;
            }
        }
    }
}

\views\business\context\modules\storefront\customizer\bodies\generic\GenericBodyCustomizerView::jclinit();

