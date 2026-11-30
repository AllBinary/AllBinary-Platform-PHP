<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\meta;

class NewMetaValidationView extends \views\business\context\modules\storefront\customizer\includes\meta\MetaView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_NewMetaValidationView = false;

    public static function jclinit() {
        if (self::$jci_NewMetaValidationView) {
            return;
        }
        self::$jci_NewMetaValidationView = true;
    }

    public function initFields_NewMetaValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NewMetaValidationView_1($transformInfoInterface) {
        $this->jinit_MetaView_1($transformInfoInterface);
        $this->initFields_NewMetaValidationView();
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
        } catch (\Throwable $jxN70513) {
            $jcN70513 = \JR::caught($jxN70513);
            if (($jcN70513 instanceof \java\lang\Exception)) {
                $e = $jcN70513;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70513;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70824) {
            $jcN70824 = \JR::caught($jxN70824);
            if (($jcN70824 instanceof \java\lang\Exception)) {
                $e = $jcN70824;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN70824;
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

\views\business\context\modules\storefront\customizer\includes\meta\NewMetaValidationView::jclinit();

