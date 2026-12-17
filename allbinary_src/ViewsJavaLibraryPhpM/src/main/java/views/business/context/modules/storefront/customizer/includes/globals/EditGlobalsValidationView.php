<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\globals;

class EditGlobalsValidationView extends \views\business\context\modules\storefront\customizer\includes\globals\GlobalsView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_EditGlobalsValidationView = false;

    public static function jclinit() {
        if (self::$jci_EditGlobalsValidationView) {
            return;
        }
        self::$jci_EditGlobalsValidationView = true;
    }

    public function initFields_EditGlobalsValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EditGlobalsValidationView_1($transformInfoInterface) {
        $this->jinit_GlobalsView_1($transformInfoInterface);
        $this->initFields_EditGlobalsValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $isValid = true;
            return $isValid;
        } catch (\Throwable $jxN71431) {
            $jcN71431 = \JR::caught($jxN71431);
            if (($jcN71431 instanceof \java\lang\Exception)) {
                $e = $jcN71431;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71431;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71705) {
            $jcN71705 = \JR::caught($jxN71705);
            if (($jcN71705 instanceof \java\lang\Exception)) {
                $e = $jcN71705;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN71705;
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

\views\business\context\modules\storefront\customizer\includes\globals\EditGlobalsValidationView::jclinit();

