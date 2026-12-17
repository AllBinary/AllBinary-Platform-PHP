<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\bodies\generic\title;

class InsertTitleBodyValidationView extends \views\business\context\modules\storefront\customizer\bodies\generic\title\TitleBodyCustomizerView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_InsertTitleBodyValidationView = false;

    public static function jclinit() {
        if (self::$jci_InsertTitleBodyValidationView) {
            return;
        }
        self::$jci_InsertTitleBodyValidationView = true;
    }

    public function initFields_InsertTitleBodyValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InsertTitleBodyValidationView_1($transformInfoInterface) {
        $this->jinit_TitleBodyCustomizerView_1($transformInfoInterface);
        $this->initFields_InsertTitleBodyValidationView();
        $requestHashMap = (new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($this->getPageContext_0())->toHashMap_0();
        $this->titleBody = (new \org\allbinary\logic\visual\transform\template\customizer\bodies\title\TitleBodyValidation())->jinit_TitleBodyValidation_1($requestHashMap);
        return $this;
    }
    public function toXmlDoc_0() {
        return null;
    }
    public function isValid_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('Started Validation', $this, $this->commonStrings->IS_VALID);
            }
            $isValid = $this->titleBody->isValid_0();
            if ((\JR::same($isValid, true))) {
                \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->insert_2($this->getTransformInfoInterface_0(), $this->titleBody);
            }
            return $isValid;
        } catch (\Throwable $jxN72229) {
            $jcN72229 = \JR::caught($jxN72229);
            if (($jcN72229 instanceof \java\lang\Exception)) {
                $e = $jcN72229;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN72229;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->titleBody->validationInfo_0());
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN72725) {
            $jcN72725 = \JR::caught($jxN72725);
            if (($jcN72725 instanceof \java\lang\Exception)) {
                $e = $jcN72725;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN72725;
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
        try {
            return \views\business\context\modules\storefront\customizer\StoreCustomizerComponentUtil::getInstance_0()->generate_2($this->abeClientInformation, $this->getTransformInfoInterface_0());
        } catch (\Throwable $jxN73110) {
            $jcN73110 = \JR::caught($jxN73110);
            if (($jcN73110 instanceof \java\lang\Exception)) {
                $e = $jcN73110;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN73110;
            }
        }
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\business\context\modules\storefront\customizer\bodies\generic\title\InsertTitleBodyValidationView::jclinit();

