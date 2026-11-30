<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\hedges\header;

class NewHeaderValidationView extends \views\business\context\modules\storefront\customizer\hedges\header\TopBarView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_NewHeaderValidationView = false;

    public static function jclinit() {
        if (self::$jci_NewHeaderValidationView) {
            return;
        }
        self::$jci_NewHeaderValidationView = true;
    }

    public function initFields_NewHeaderValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NewHeaderValidationView_1($transformInfoInterface) {
        $this->jinit_TopBarView_1($transformInfoInterface);
        $this->initFields_NewHeaderValidationView();
        $this->heading = (new \org\allbinary\logic\visual\transform\template\customizer\hedges\heading\HeadingValidation())->jinit_HeadingValidation_0();
        return $this;
    }
    public function toXmlDoc_0() {
        return null;
    }
    public function isValid_0() {
        try {
            \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->insert_2($this->getTransformInfoInterface_0(), $this);
            return true;
        } catch (\Throwable $jxN70752) {
            $jcN70752 = \JR::caught($jxN70752);
            if (($jcN70752 instanceof \java\lang\Exception)) {
                $e = $jcN70752;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70752;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->heading->validationInfo_0());
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71052) {
            $jcN71052 = \JR::caught($jxN71052);
            if (($jcN71052 instanceof \java\lang\Exception)) {
                $e = $jcN71052;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN71052;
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

\views\business\context\modules\storefront\customizer\hedges\header\NewHeaderValidationView::jclinit();

