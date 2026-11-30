<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\style\css;

class NewCssValidationView extends \views\business\context\modules\storefront\customizer\includes\style\css\CssCustomizerView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_NewCssValidationView = false;

    public static function jclinit() {
        if (self::$jci_NewCssValidationView) {
            return;
        }
        self::$jci_NewCssValidationView = true;
    }

    public function initFields_NewCssValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NewCssValidationView_1($transformInfoInterface) {
        $this->jinit_CssCustomizerView_1($transformInfoInterface);
        $this->initFields_NewCssValidationView();
        $this->styleValidationInterface = (new \org\allbinary\logic\visual\transform\template\customizer\includes\style\css\GenericCssStyleValidation())->jinit_GenericCssStyleValidation_0();
        return $this;
    }
    public function toXmlDoc_0() {
        return null;
    }
    public function isValid_0() {
        try {
            {
                \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->insert_2($this->getTransformInfoInterface_0(), $this->styleValidationInterface);
            }
            return true;
        } catch (\Throwable $jxN70603) {
            $jcN70603 = \JR::caught($jxN70603);
            if (($jcN70603 instanceof \java\lang\Exception)) {
                $e = $jcN70603;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70603;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->styleValidationInterface->validationInfo_0());
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70922) {
            $jcN70922 = \JR::caught($jxN70922);
            if (($jcN70922 instanceof \java\lang\Exception)) {
                $e = $jcN70922;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN70922;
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

\views\business\context\modules\storefront\customizer\includes\style\css\NewCssValidationView::jclinit();

