<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\style\css;

class EditCssValidationView extends \views\business\context\modules\storefront\customizer\includes\style\css\CssCustomizerView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_EditCssValidationView = false;

    public static function jclinit() {
        if (self::$jci_EditCssValidationView) {
            return;
        }
        self::$jci_EditCssValidationView = true;
    }

    public function initFields_EditCssValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EditCssValidationView_1($transformInfoInterface) {
        $this->jinit_CssCustomizerView_1($transformInfoInterface);
        $this->initFields_EditCssValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $document = \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->getViewDataForComponentsInObjectConfig_1($this->getTransformInfoInterface_0());
            $this->styleValidationInterface = (new \org\allbinary\logic\visual\transform\template\customizer\includes\style\css\GenericCssStyleValidation())->jinit_GenericCssStyleValidation_1($document);
            $isValid = $this->styleValidationInterface->isValid_0();
            return $isValid;
        } catch (\Throwable $jxN71604) {
            $jcN71604 = \JR::caught($jxN71604);
            if (($jcN71604 instanceof \java\lang\Exception)) {
                $e = $jcN71604;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71604;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->styleValidationInterface->validationInfo_0());
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71985) {
            $jcN71985 = \JR::caught($jxN71985);
            if (($jcN71985 instanceof \java\lang\Exception)) {
                $e = $jcN71985;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN71985;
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

\views\business\context\modules\storefront\customizer\includes\style\css\EditCssValidationView::jclinit();

