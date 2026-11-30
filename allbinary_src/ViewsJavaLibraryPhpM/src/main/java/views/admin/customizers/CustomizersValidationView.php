<?php
// Generated Code Do Not Modify
namespace views\admin\customizers;

class CustomizersValidationView extends \views\admin\customizers\CustomizersView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_CustomizersValidationView = false;

    public static function jclinit() {
        if (self::$jci_CustomizersValidationView) {
            return;
        }
        self::$jci_CustomizersValidationView = true;
    }

    public function initFields_CustomizersValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CustomizersValidationView_1($transformInfoInterface) {
        $this->jinit_CustomizersView_1($transformInfoInterface);
        $this->initFields_CustomizersValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            if (($this->customizersVector->size_0() > 0)) {
                return true;
            } else {
                return false;
            }
        } catch (\Throwable $jxN70096) {
            $jcN70096 = \JR::caught($jxN70096);
            if (($jcN70096 instanceof \java\lang\Exception)) {
                $e = $jcN70096;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70096;
            }
        }
    }
    public function validationInfo_0() {
        try {
            return 'No Customizers';
        } catch (\Throwable $jxN70390) {
            $jcN70390 = \JR::caught($jxN70390);
            if (($jcN70390 instanceof \java\lang\Exception)) {
                $e = $jcN70390;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN70390;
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

\views\admin\customizers\CustomizersValidationView::jclinit();

