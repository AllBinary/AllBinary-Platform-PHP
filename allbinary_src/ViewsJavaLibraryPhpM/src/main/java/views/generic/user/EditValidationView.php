<?php
// Generated Code Do Not Modify
namespace views\generic\user;

class EditValidationView extends \views\generic\user\UserView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_EditValidationView = false;

    public static function jclinit() {
        if (self::$jci_EditValidationView) {
            return;
        }
        self::$jci_EditValidationView = true;
    }

    public function initFields_EditValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EditValidationView_1($transformInfoInterface) {
        $this->jinit_UserView_1($transformInfoInterface);
        $this->initFields_EditValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            if ((\JR::same(\org\allbinary\business\user\username\UserName::getInstance_0()->isValid_1($this->getWeblisketSession_0()->getUserName_0()), false))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('Failed to validate username', $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            $this->user = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($this->getWeblisketSession_0()->getUserName_0());
            if (($this->user === null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User does not exist', $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            if ((\JR::same($this->user->isValid_0(), false))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User exists but is invalid - Probably manually modified', $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            return true;
        } catch (\Throwable $jxN73327) {
            $jcN73327 = \JR::caught($jxN73327);
            if (($jcN73327 instanceof \java\lang\Exception)) {
                $e = $jcN73327;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN73327;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((\JR::same(\org\allbinary\business\user\username\UserName::getInstance_0()->isValid_1($this->getWeblisketSession_0()->getUserName_0()), false))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('Failed to validate username', $this, 'validationInfo()');
                }
                $stringBuffer->append_1('Session User Name is not valid - Your session data has been logged!');
            }
            if (($this->user === null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User does not exist', $this, $this->commonStrings->IS_VALID);
                }
                $stringBuffer->append_1('User profile does not exist - Your session data has been logged!');
            }
            if ((\JR::same($this->user->isValid_0(), false))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User exists but is invalid - Probably manually modified', $this, $this->commonStrings->IS_VALID);
                }
                $stringBuffer->append_1($this->user->validationInfo_0());
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN74189) {
            $jcN74189 = \JR::caught($jxN74189);
            if (($jcN74189 instanceof \java\lang\Exception)) {
                $e = $jcN74189;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN74189;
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

\views\generic\user\EditValidationView::jclinit();

