<?php
// Generated Code Do Not Modify
namespace views\generic\user;

class DeleteValidationUserView extends \views\generic\user\UserView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $userName = null;
    public static $jci_DeleteValidationUserView = false;

    public static function jclinit() {
        if (self::$jci_DeleteValidationUserView) {
            return;
        }
        self::$jci_DeleteValidationUserView = true;
    }

    public function initFields_DeleteValidationUserView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_DeleteValidationUserView_1($transformInfoInterface) {
        $this->jinit_UserView_1($transformInfoInterface);
        $this->initFields_DeleteValidationUserView();
        $httpServletRequest = $this->getPageContext_0()->getRequest_0();
        $hashMap = (new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($httpServletRequest)->toHashMap_0();
        $this->userName = (new \org\allbinary\business\user\username\UserName())->jinit_UserName_1($hashMap)->get_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('User Name: ' . \JR::s($this->userName)), $this, $this->commonStrings->CONSTRUCTOR);
        }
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
            return true;
        } catch (\Throwable $jxN71874) {
            $jcN71874 = \JR::caught($jxN71874);
            if (($jcN71874 instanceof \java\lang\Exception)) {
                $e = $jcN71874;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71874;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((\JR::same(\org\allbinary\business\user\username\UserName::getInstance_0()->isValid_1($this->userName), true))) {
                $this->user = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($this->userName);
                if (($this->user === null)) {
                    $stringBuffer->append_1('User does not exist.<br />');
                }
            } else {
                $stringBuffer->append_1('User Name is not valid.<br />');
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN72300) {
            $jcN72300 = \JR::caught($jxN72300);
            if (($jcN72300 instanceof \java\lang\Exception)) {
                $e = $jcN72300;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN72300;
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

\views\generic\user\DeleteValidationUserView::jclinit();

