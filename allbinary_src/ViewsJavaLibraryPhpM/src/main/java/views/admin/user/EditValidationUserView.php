<?php
// Generated Code Do Not Modify
namespace views\admin\user;

class EditValidationUserView extends \views\admin\user\UserView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $userName = null;
    public static $jci_EditValidationUserView = false;

    public static function jclinit() {
        if (self::$jci_EditValidationUserView) {
            return;
        }
        self::$jci_EditValidationUserView = true;
    }

    public function initFields_EditValidationUserView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EditValidationUserView_1($transformInfoInterface) {
        $this->jinit_UserView_1($transformInfoInterface);
        $this->initFields_EditValidationUserView();
        $httpServletRequest = $this->getPageContext_0()->getRequest_0();
        $hashMap = (new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($httpServletRequest)->toHashMap_0();
        $this->userName = (new \org\allbinary\business\user\username\UserName())->jinit_UserName_1($hashMap)->get_0();
        return $this;
    }
    public function isValid_0() {
        try {
            if ((\JR::same(\org\allbinary\business\user\username\UserName::getInstance_0()->isValid_1($this->userName), true))) {
                $this->user = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($this->userName);
                if (($this->user === null)) {
                    return false;
                }
            } else {
                return false;
            }
            return $this->user->isValid_0();
        } catch (\Throwable $jxN72930) {
            $jcN72930 = \JR::caught($jxN72930);
            if (($jcN72930 instanceof \java\lang\Exception)) {
                $e = $jcN72930;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN72930;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((\JR::same(\org\allbinary\business\user\username\UserName::getInstance_0()->isValid_1($this->userName), true))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User Name is valid', $this, 'validationInfo()');
                }
                $this->user = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($this->userName);
                if (($this->user === null)) {
                    $stringBuffer->append_1('User does not exist.<br />');
                    return $stringBuffer->toString_0();
                }
            } else {
                $stringBuffer->append_1('User Name is not valid.<br />');
                return $stringBuffer->toString_0();
            }
            if ((\JR::same($this->user->isValid_0(), false))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User exists but is invalid - Probably manually modified', $this, 'validationInfo()');
                }
                $stringBuffer->append_1('User data is not valid - Please call administrator.<br />');
                $stringBuffer->append_1($this->user->validationInfo_0());
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN73373) {
            $jcN73373 = \JR::caught($jxN73373);
            if (($jcN73373 instanceof \java\lang\Exception)) {
                $e = $jcN73373;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN73373;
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

\views\admin\user\EditValidationUserView::jclinit();

