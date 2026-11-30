<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\globals;

class InsertGlobalsValidationView extends \views\business\context\modules\storefront\customizer\includes\globals\GlobalsView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_InsertGlobalsValidationView = false;

    public static function jclinit() {
        if (self::$jci_InsertGlobalsValidationView) {
            return;
        }
        self::$jci_InsertGlobalsValidationView = true;
    }

    public function initFields_InsertGlobalsValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InsertGlobalsValidationView_1($transformInfoInterface) {
        $this->jinit_GlobalsView_1($transformInfoInterface);
        $this->initFields_InsertGlobalsValidationView();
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
        } catch (\Throwable $jxN70454) {
            $jcN70454 = \JR::caught($jxN70454);
            if (($jcN70454 instanceof \java\lang\Exception)) {
                $e = $jcN70454;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70454;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70785) {
            $jcN70785 = \JR::caught($jxN70785);
            if (($jcN70785 instanceof \java\lang\Exception)) {
                $e = $jcN70785;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN70785;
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

\views\business\context\modules\storefront\customizer\includes\globals\InsertGlobalsValidationView::jclinit();

