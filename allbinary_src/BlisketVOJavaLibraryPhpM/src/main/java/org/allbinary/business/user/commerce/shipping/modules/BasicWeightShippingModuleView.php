<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping\modules;

class BasicWeightShippingModuleView extends \org\allbinary\business\user\commerce\shipping\modules\BasicWeightShippingModule implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public static $jci_BasicWeightShippingModuleView = false;

    public static function jclinit() {
        if (self::$jci_BasicWeightShippingModuleView) {
            return;
        }
        self::$jci_BasicWeightShippingModuleView = true;
    }

    public function initFields_BasicWeightShippingModuleView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicWeightShippingModuleView_0() {
        $this->jinit_BasicWeightShippingModule_0();
        $this->initFields_BasicWeightShippingModuleView();
        return $this;
    }
    public function isValid_0() {
        return null;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function validationInfo_0() {
        return null;
    }
    public function toXmlNode_1($document) {
        try {
            $shippingMethodNode = $document->createElement_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$NAME);
            $shippingMethodNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\shipping\ShippingMethodData::$NAME, $this->getName_0()));
            $shippingMethodNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\shipping\ShippingMethodData::$DESCRIPTION, $this->getDescription_0()));
            return $shippingMethodNode;
        } catch (\Throwable $jxN70761) {
            $jcN70761 = \JR::caught($jxN70761);
            if (($jcN70761 instanceof \java\lang\Exception)) {
                $e = $jcN70761;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toXmlNode', $e);
            }
            return null;
            } else {
                throw $jxN70761;
            }
        }
    }
    public function toXmlDoc_0() {
        try {
            $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
            return $document;
        } catch (\Throwable $jxN71215) {
            $jcN71215 = \JR::caught($jxN71215);
            if (($jcN71215 instanceof \java\lang\Exception)) {
                $e = $jcN71215;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toXmlDoc', $e);
            }
            return null;
            } else {
                throw $jxN71215;
            }
        }
    }
    public function view_0() {
        try {
            return $this->commonStrings->NOT_IMPLEMENTED;
        } catch (\Throwable $jxN71480) {
            $jcN71480 = \JR::caught($jxN71480);
            if (($jcN71480 instanceof \java\lang\Exception)) {
                $e = $jcN71480;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view', $e);
            }
            return null;
            } else {
                throw $jxN71480;
            }
        }
    }
}

\org\allbinary\business\user\commerce\shipping\modules\BasicWeightShippingModuleView::jclinit();

