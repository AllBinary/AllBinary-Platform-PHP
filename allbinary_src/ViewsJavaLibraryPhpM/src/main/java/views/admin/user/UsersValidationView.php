<?php
// Generated Code Do Not Modify
namespace views\admin\user;

class UsersValidationView extends \views\admin\user\UsersView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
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
        $httpTransformInfoInterface = $this->getTransformInfoInterface_0();
        $role = $httpTransformInfoInterface->getPropertiesHashMap_0()->get_1(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME));
        $userRole = \org\allbinary\business\user\role\UserRoleB::getRole_1($role);
        $this->userVector = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUsersWithRole_1($userRole);
        return $this;
    }
    public function isValid_0() {
        try {
            if (($this->userVector->size_0() > 0)) {
                return true;
            } else {
                return false;
            }
        } catch (\Throwable $jxN71455) {
            $jcN71455 = \JR::caught($jxN71455);
            if (($jcN71455 instanceof \java\lang\Exception)) {
                $e = $jcN71455;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71455;
            }
        }
    }
    public function validationInfo_0() {
        try {
            return 'No Users';
        } catch (\Throwable $jxN71756) {
            $jcN71756 = \JR::caught($jxN71756);
            if (($jcN71756 instanceof \java\lang\Exception)) {
                $e = $jcN71756;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN71756;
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

\views\admin\user\UsersValidationView::jclinit();

