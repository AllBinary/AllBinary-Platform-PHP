<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\meta;

class InsertMetaValidationView extends \views\business\context\modules\storefront\customizer\includes\meta\MetaView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_InsertMetaValidationView = false;

    public static function jclinit() {
        if (self::$jci_InsertMetaValidationView) {
            return;
        }
        self::$jci_InsertMetaValidationView = true;
    }

    public function initFields_InsertMetaValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InsertMetaValidationView_1($transformInfoInterface) {
        $this->jinit_MetaView_1($transformInfoInterface);
        $this->initFields_InsertMetaValidationView();
        return $this;
    }
    public function toXmlDoc_0() {
        return null;
    }
    public function isValid_0() {
        try {
            $isValid = true;
            \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->insert_2($this->getTransformInfoInterface_0(), $this);
            return $isValid;
        } catch (\Throwable $jxN70459) {
            $jcN70459 = \JR::caught($jxN70459);
            if (($jcN70459 instanceof \java\lang\Exception)) {
                $e = $jcN70459;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70459;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70790) {
            $jcN70790 = \JR::caught($jxN70790);
            if (($jcN70790 instanceof \java\lang\Exception)) {
                $e = $jcN70790;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN70790;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\business\context\modules\storefront\customizer\includes\meta\InsertMetaValidationView::jclinit();

