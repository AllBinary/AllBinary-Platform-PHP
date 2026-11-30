<?php
// Generated Code Do Not Modify
namespace views\admin\workflow;

class UpdateView extends \views\admin\workflow\WorkFlowView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_UpdateView = false;

    public static function jclinit() {
        if (self::$jci_UpdateView) {
            return;
        }
        self::$jci_UpdateView = true;
    }

    public function initFields_UpdateView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UpdateView_1($transformInfoInterface) {
        $this->jinit_WorkFlowView_1($transformInfoInterface);
        $this->initFields_UpdateView();
        return $this;
    }
    public function isValid_0() {
        try {
            return true;
        } catch (\Throwable $jxN70159) {
            $jcN70159 = \JR::caught($jxN70159);
            if (($jcN70159 instanceof \java\lang\Exception)) {
                $e = $jcN70159;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70159;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70398) {
            $jcN70398 = \JR::caught($jxN70398);
            if (($jcN70398 instanceof \java\lang\Exception)) {
                $e = $jcN70398;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN70398;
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

\views\admin\workflow\UpdateView::jclinit();

