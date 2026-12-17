<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\globals;

class NewGlobalsValidationView extends \views\business\context\modules\storefront\customizer\includes\globals\GlobalsView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_NewGlobalsValidationView = false;

    public static function jclinit() {
        if (self::$jci_NewGlobalsValidationView) {
            return;
        }
        self::$jci_NewGlobalsValidationView = true;
    }

    public function initFields_NewGlobalsValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NewGlobalsValidationView_1($transformInfoInterface) {
        $this->jinit_GlobalsView_1($transformInfoInterface);
        $this->initFields_NewGlobalsValidationView();
        return $this;
    }
    public function toXmlDoc_0() {
        return null;
    }
    public function isValid_0() {
        try {
            {
                \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->insert_2($this->getTransformInfoInterface_0(), $this);
            }
            return true;
        } catch (\Throwable $jxN71686) {
            $jcN71686 = \JR::caught($jxN71686);
            if (($jcN71686 instanceof \java\lang\Exception)) {
                $e = $jcN71686;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71686;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71997) {
            $jcN71997 = \JR::caught($jxN71997);
            if (($jcN71997 instanceof \java\lang\Exception)) {
                $e = $jcN71997;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN71997;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function view_0() {
        return \views\ValidationOnlyTempUtil::getInstance_0()->view_1($this);
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\business\context\modules\storefront\customizer\includes\globals\NewGlobalsValidationView::jclinit();

