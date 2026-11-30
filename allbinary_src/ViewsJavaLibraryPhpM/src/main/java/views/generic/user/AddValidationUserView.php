<?php
// Generated Code Do Not Modify
namespace views\generic\user;

class AddValidationUserView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $user = null;
    public static $jci_AddValidationUserView = false;

    public static function jclinit() {
        if (self::$jci_AddValidationUserView) {
            return;
        }
        self::$jci_AddValidationUserView = true;
    }

    public function initFields_AddValidationUserView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AddValidationUserView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_AddValidationUserView();
        $this->user = \org\allbinary\business\user\NewUserFactory::getInstance_1($transformInfoInterface);
        return $this;
    }
    public function isValid_0() {
        try {
            if ((\org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($this->user->getUserName_0()) !== null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User already in existance.', $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            if ((\JR::same($this->user->isValid_0(), false))) {
                return false;
            }
            return true;
        } catch (\Throwable $jxN71562) {
            $jcN71562 = \JR::caught($jxN71562);
            if (($jcN71562 instanceof \java\lang\Exception)) {
                $e = $jcN71562;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71562;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((\org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($this->user->getUserName_0()) !== null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('User already exists', $this, 'validationInfo()');
                }
                $stringBuffer->append_1('The User Name you selected is already in use.<br/>  Please select another User Name.<br />');
            }
            if ((\JR::same($this->user->isValid_0(), false))) {
                $stringBuffer->append_1($this->user->validationInfo_0());
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN72067) {
            $jcN72067 = \JR::caught($jxN72067);
            if (($jcN72067 instanceof \java\lang\Exception)) {
                $e = $jcN72067;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN72067;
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

\views\generic\user\AddValidationUserView::jclinit();

