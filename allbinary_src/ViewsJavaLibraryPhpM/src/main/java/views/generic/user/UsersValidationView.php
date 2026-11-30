<?php
// Generated Code Do Not Modify
namespace views\generic\user;

class UsersValidationView extends \views\generic\user\UsersView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_UsersValidationView = false;

    public static function jclinit() {
        if (self::$jci_UsersValidationView) {
            return;
        }
        self::$jci_UsersValidationView = true;
    }

    public function initFields_UsersValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UsersValidationView_1($transformInfoInterface) {
        $this->jinit_UsersView_1($transformInfoInterface);
        $this->initFields_UsersValidationView();
        $this->userVector = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getCustomers_0();
        return $this;
    }
    public function isValid_0() {
        try {
            if (($this->userVector->size_0() > 0)) {
                return true;
            } else {
                return false;
            }
        } catch (\Throwable $jxN70913) {
            $jcN70913 = \JR::caught($jxN70913);
            if (($jcN70913 instanceof \java\lang\Exception)) {
                $e = $jcN70913;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70913;
            }
        }
    }
    public function validationInfo_0() {
        try {
            return 'No Users';
        } catch (\Throwable $jxN71214) {
            $jcN71214 = \JR::caught($jxN71214);
            if (($jcN71214 instanceof \java\lang\Exception)) {
                $e = $jcN71214;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN71214;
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

\views\generic\user\UsersValidationView::jclinit();

