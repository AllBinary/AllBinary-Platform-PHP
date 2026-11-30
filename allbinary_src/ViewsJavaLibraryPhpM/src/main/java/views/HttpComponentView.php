<?php
// Generated Code Do Not Modify
namespace views;

class HttpComponentView extends \org\allbinary\logic\visual\transform\info\TransformInfoHttpComposite implements \org\allbinary\logic\visual\transform\TransformInterface {
    public $logUtil = null;
    public $abeClientInformation = null;
    public $domNodeInterfaceVector = null;
    public $transformDocumentInterface = null;
    public $NO_TYPE = 0;
    public static $jci_HttpComponentView = false;

    public static function jclinit() {
        if (self::$jci_HttpComponentView) {
            return;
        }
        self::$jci_HttpComponentView = true;
    }

    public function initFields_HttpComponentView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        $this->NO_TYPE = 0;
        return $this;
    }
    public function jinit_HttpComponentView_1($transformInfoInterface) {
        $this->jinit_TransformInfoHttpComposite_1($transformInfoInterface);
        $this->initFields_HttpComponentView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->domNodeInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->setTransformDocumentInterface_1(\org\allbinary\logic\visual\transform\data\TransformHttpRequestDocumentFactory::getInstance_2($this->getPageContext_0(), $this->getWeblisketSession_0()));
        return $this;
    }
    public function getTypeId_0() {
        return $this->NO_TYPE;
    }
    public function getTransformDocumentInterface_0() {
        return $this->transformDocumentInterface;
    }
    public function setTransformDocumentInterface_1($transformDocumentInterface) {
        $this->transformDocumentInterface = $transformDocumentInterface;
    }
    public function addDomNodeInterface_1($domNodeInterface) {
        $this->domNodeInterfaceVector->add_1($domNodeInterface);
    }
    public function toXmlDoc_0() {
        try {
            $size = $this->domNodeInterfaceVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $domNodeInterface = $this->domNodeInterfaceVector->get_1($index);
                $this->transformDocumentInterface->getBaseNode_0()->appendChild_1($domNodeInterface->toXmlNode_1($this->transformDocumentInterface->getDoc_0()));
            }
            return $this->getTransformDocumentInterface_0()->getDoc_0();
        } catch (\Throwable $jxN72390) {
            $jcN72390 = \JR::caught($jxN72390);
            if (($jcN72390 instanceof \java\lang\Exception)) {
                $e = $jcN72390;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toXmlDoc()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN72390;
            }
        }
    }
    public function getDoc_0() {
        $document = $this->getTransformInfoInterface_0()->getDataDocument_0();
        $node = \org\allbinary\data\tree\dom\DomNodeHelper::getFirstChildElement_1($document);
        if (($node !== null)) {
            $dataNode = $this->getTransformDocumentInterface_0()->getDoc_0()->importNode_2($node, true);
            if (($dataNode !== null)) {
                $this->getTransformDocumentInterface_0()->getBaseNode_0()->appendChild_1($dataNode);
            }
        }
        return $this->getTransformDocumentInterface_0()->getDoc_0();
    }
    public function view_0() {
        try {
            $this->toXmlDoc_0();
            $success = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->getDoc_0());
            $result = (new \org\allbinary\logic\visual\transform\BasicTransformer())->jinit_BasicTransformer_2($this->abeClientInformation, $this->getTransformInfoInterface_0())->translate_1($success);
            return $result;
        } catch (\Throwable $jxN73225) {
            $jcN73225 = \JR::caught($jxN73225);
            if (($jcN73225 instanceof \java\lang\Exception)) {
                $e = $jcN73225;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN73225;
            }
        }
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\HttpComponentView::jclinit();

