<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\bodies\generic;

class EditGenericBodyValidationView extends \views\business\context\modules\storefront\customizer\bodies\generic\GenericBodyCustomizerView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_EditGenericBodyValidationView = false;

    public static function jclinit() {
        if (self::$jci_EditGenericBodyValidationView) {
            return;
        }
        self::$jci_EditGenericBodyValidationView = true;
    }

    public function initFields_EditGenericBodyValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EditGenericBodyValidationView_1($transformInfoInterface) {
        $this->jinit_GenericBodyCustomizerView_1($transformInfoInterface);
        $this->initFields_EditGenericBodyValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $document = \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->getViewDataForComponentsInObjectConfig_1($this->getTransformInfoInterface_0());
            $this->body = (new \org\allbinary\logic\visual\transform\template\customizer\bodies\GenericBodyValidation())->jinit_GenericBodyValidation_1($document);
            $isValid = $this->body->isValid_0();
            return $isValid;
        } catch (\Throwable $jxN70428) {
            $jcN70428 = \JR::caught($jxN70428);
            if (($jcN70428 instanceof \java\lang\Exception)) {
                $e = $jcN70428;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70428;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->body->validationInfo_0());
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70809) {
            $jcN70809 = \JR::caught($jxN70809);
            if (($jcN70809 instanceof \java\lang\Exception)) {
                $e = $jcN70809;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN70809;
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

\views\business\context\modules\storefront\customizer\bodies\generic\EditGenericBodyValidationView::jclinit();

