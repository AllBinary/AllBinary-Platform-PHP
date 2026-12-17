<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\meta;

class EditMetaValidationView extends \views\business\context\modules\storefront\customizer\includes\meta\MetaView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_EditMetaValidationView = false;

    public static function jclinit() {
        if (self::$jci_EditMetaValidationView) {
            return;
        }
        self::$jci_EditMetaValidationView = true;
    }

    public function initFields_EditMetaValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EditMetaValidationView_1($transformInfoInterface) {
        $this->jinit_MetaView_1($transformInfoInterface);
        $this->initFields_EditMetaValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $isValid = true;
            return $isValid;
        } catch (\Throwable $jxN71436) {
            $jcN71436 = \JR::caught($jxN71436);
            if (($jcN71436 instanceof \java\lang\Exception)) {
                $e = $jcN71436;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71436;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71710) {
            $jcN71710 = \JR::caught($jxN71710);
            if (($jcN71710 instanceof \java\lang\Exception)) {
                $e = $jcN71710;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN71710;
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

\views\business\context\modules\storefront\customizer\includes\meta\EditMetaValidationView::jclinit();

