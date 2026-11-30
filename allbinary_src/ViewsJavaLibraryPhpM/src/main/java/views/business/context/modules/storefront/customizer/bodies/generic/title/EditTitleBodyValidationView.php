<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\bodies\generic\title;

class EditTitleBodyValidationView extends \views\business\context\modules\storefront\customizer\bodies\generic\title\TitleBodyCustomizerView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_EditTitleBodyValidationView = false;

    public static function jclinit() {
        if (self::$jci_EditTitleBodyValidationView) {
            return;
        }
        self::$jci_EditTitleBodyValidationView = true;
    }

    public function initFields_EditTitleBodyValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EditTitleBodyValidationView_1($transformInfoInterface) {
        $this->jinit_TitleBodyCustomizerView_1($transformInfoInterface);
        $this->initFields_EditTitleBodyValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $document = \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->getViewDataForComponentsInObjectConfig_1($this->getTransformInfoInterface_0());
            $this->titleBody = (new \org\allbinary\logic\visual\transform\template\customizer\bodies\title\TitleBodyValidation())->jinit_TitleBodyValidation_1($document);
            $isValid = $this->titleBody->isValid_0();
            return $isValid;
        } catch (\Throwable $jxN70550) {
            $jcN70550 = \JR::caught($jxN70550);
            if (($jcN70550 instanceof \java\lang\Exception)) {
                $e = $jcN70550;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70550;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->titleBody->validationInfo_0());
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70931) {
            $jcN70931 = \JR::caught($jxN70931);
            if (($jcN70931 instanceof \java\lang\Exception)) {
                $e = $jcN70931;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN70931;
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

\views\business\context\modules\storefront\customizer\bodies\generic\title\EditTitleBodyValidationView::jclinit();

