<?php
// Generated Code Do Not Modify
namespace tags\generic\user;

class UserTag extends \tags\StoreValidationTransformTag {
    public $role = null;
    public static $jci_UserTag = false;

    public static function jclinit() {
        if (self::$jci_UserTag) {
            return;
        }
        self::$jci_UserTag = true;
    }

    public function initFields_UserTag() {
        return $this;
    }
    public function jinit_UserTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_UserTag();
        return $this;
    }
    public function setRole_1($value) {
        $this->role = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\user\role\UserRoleData::$NAME, $this->role);
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), (\JR::s(\org\allbinary\globals\GLOBALS2::$EDIT) . \JR::s(\org\allbinary\globals\GLOBALS2::$EDIT))) == 0)) {
                    $this->setName_1('Edit Session Validation User View - i.e. User Profile Edit');
                    $this->setObjectFile_1('views.generic.user.EditValidationView');
                }
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$NEW) == 0)) {
                    $this->setName_1('New User View');
                    $this->setObjectFile_1('views.generic.user.NewUserView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0)) {
                    $this->setName_1('Add Validation User View');
                    $this->setObjectFile_1('views.generic.user.AddValidationUserView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                    $this->setName_1('Validation User View');
                    $this->setObjectFile_1('views.generic.user.ViewValidationUserView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$EDIT) == 0)) {
                    $this->setName_1('Validation User View');
                    $this->setObjectFile_1('views.generic.user.EditValidationUserView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->UPDATE) == 0)) {
                    $this->setName_1('Update Validation User View');
                    $this->setObjectFile_1('views.generic.user.UpdateValidationUserView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DELETE) == 0)) {
                    $this->setName_1('Delete Validation User View');
                    $this->setObjectFile_1('views.generic.user.DeleteValidationUserView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$BACKUP) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$RESTORE) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DROP) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->CREATE) == 0)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('View not implemented'));
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67881) {
            $jcN67881 = \JR::caught($jxN67881);
            if (($jcN67881 instanceof \java\lang\Exception)) {
                $e = $jcN67881;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67881;
            }
        }
    }
}

\tags\generic\user\UserTag::jclinit();

