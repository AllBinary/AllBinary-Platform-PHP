<?php
// Generated Code Do Not Modify
namespace views\admin\user;

class UpdateValidationUserView extends \views\business\context\HttpContextView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $user = null;
    public static $jci_UpdateValidationUserView = false;

    public static function jclinit() {
        if (self::$jci_UpdateValidationUserView) {
            return;
        }
        self::$jci_UpdateValidationUserView = true;
    }

    public function initFields_UpdateValidationUserView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UpdateValidationUserView_1($transformInfoInterface) {
        $this->jinit_HttpContextView_1($transformInfoInterface);
        $this->initFields_UpdateValidationUserView();
        $this->user = \org\allbinary\business\user\NewUserFactory::getInstance_1($transformInfoInterface);
        return $this;
    }
    public function isValid_0() {
        try {
            if ((\org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($this->user->getUserName_0()) === null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User does not exist', $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            if ((\JR::same($this->user->isValid_0(), false))) {
                return false;
            }
            return true;
        } catch (\Throwable $jxN72712) {
            $jcN72712 = \JR::caught($jxN72712);
            if (($jcN72712 instanceof \java\lang\Exception)) {
                $e = $jcN72712;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN72712;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((\org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($this->user->getUserName_0()) === null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User does not exist', $this, 'validationInfo()');
                }
                $stringBuffer->append_1('Unable to update user that does not exist.<br />');
            }
            if ((\JR::same($this->user->isValid_0(), false))) {
                $stringBuffer->append_1($this->user->validationInfo_0());
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN73217) {
            $jcN73217 = \JR::caught($jxN73217);
            if (($jcN73217 instanceof \java\lang\Exception)) {
                $e = $jcN73217;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN73217;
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

\views\admin\user\UpdateValidationUserView::jclinit();

