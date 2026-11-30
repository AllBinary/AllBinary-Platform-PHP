<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\style\theme;

class InsertThemeValidationView extends \views\business\context\modules\storefront\customizer\includes\style\theme\ThemeCustomizerView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $requestHashMap = null;
    public static $jci_InsertThemeValidationView = false;

    public static function jclinit() {
        if (self::$jci_InsertThemeValidationView) {
            return;
        }
        self::$jci_InsertThemeValidationView = true;
    }

    public function initFields_InsertThemeValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InsertThemeValidationView_1($transformInfoInterface) {
        $this->jinit_ThemeCustomizerView_1($transformInfoInterface);
        $this->initFields_InsertThemeValidationView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, 'started');
        }
        $this->requestHashMap = (new \org\allbinary\logic\communication\http\request\NameSpaceRequestParams())->jinit_NameSpaceRequestParams_1($this->getPageContext_0())->toHashMap_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, 'begin loading theme');
        }
        return $this;
    }
    public function toXmlDoc_0() {
        return null;
    }
    public function isValid_0() {
        try {
            $isValid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('Started Validation', $this, $this->commonStrings->IS_VALID);
            }
            $themeValidation = (new \org\allbinary\logic\visual\theme\ThemeValidation())->jinit_ThemeValidation_2($this->getTransformInfoInterface_0(), $this->requestHashMap);
            if ((\JR::same($themeValidation->isValid_0(), false))) {
                $isValid = false;
            }
            $this->validationInterface = $themeValidation->getCssStyleValidation_0();
            $isValid = $this->validationInterface->isValid_0();
            if ((\JR::same($isValid, true))) {
                \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->insert_2($this->getTransformInfoInterface_0(), $this->validationInterface);
            }
            return $isValid;
        } catch (\Throwable $jxN71377) {
            $jcN71377 = \JR::caught($jxN71377);
            if (($jcN71377 instanceof \java\lang\Exception)) {
                $e = $jcN71377;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71377;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN72087) {
            $jcN72087 = \JR::caught($jxN72087);
            if (($jcN72087 instanceof \java\lang\Exception)) {
                $e = $jcN72087;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN72087;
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
        } catch (\Throwable $jxN72434) {
            $jcN72434 = \JR::caught($jxN72434);
            if (($jcN72434 instanceof \java\lang\Exception)) {
                $e = $jcN72434;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN72434;
            }
        }
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\business\context\modules\storefront\customizer\includes\style\theme\InsertThemeValidationView::jclinit();

