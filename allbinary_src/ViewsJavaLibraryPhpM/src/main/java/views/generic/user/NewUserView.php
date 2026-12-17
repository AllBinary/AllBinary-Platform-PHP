<?php
// Generated Code Do Not Modify
namespace views\generic\user;

class NewUserView extends \views\generic\user\UserView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_NewUserView = false;

    public static function jclinit() {
        if (self::$jci_NewUserView) {
            return;
        }
        self::$jci_NewUserView = true;
    }

    public function initFields_NewUserView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NewUserView_1($transformInfoInterface) {
        $this->jinit_UserView_1($transformInfoInterface);
        $this->initFields_NewUserView();
        $this->user = \org\allbinary\business\user\NewUserFactory::getInstance_0();
        return $this;
    }
    public function isValid_0() {
        try {
            return true;
        } catch (\Throwable $jxN71697) {
            $jcN71697 = \JR::caught($jxN71697);
            if (($jcN71697 instanceof \java\lang\Exception)) {
                $e = $jcN71697;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71697;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Please Contact Administrator');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71932) {
            $jcN71932 = \JR::caught($jxN71932);
            if (($jcN71932 instanceof \java\lang\Exception)) {
                $e = $jcN71932;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN71932;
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

\views\generic\user\NewUserView::jclinit();

