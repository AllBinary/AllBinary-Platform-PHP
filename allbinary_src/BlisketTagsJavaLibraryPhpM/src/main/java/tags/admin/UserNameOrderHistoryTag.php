<?php
// Generated Code Do Not Modify
namespace tags\admin;

class UserNameOrderHistoryTag extends \tags\StoreValidationTransformTag {
    public $status = null;
    public static $jci_UserNameOrderHistoryTag = false;

    public static function jclinit() {
        if (self::$jci_UserNameOrderHistoryTag) {
            return;
        }
        self::$jci_UserNameOrderHistoryTag = true;
    }

    public function initFields_UserNameOrderHistoryTag() {
        return $this;
    }
    public function jinit_UserNameOrderHistoryTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_UserNameOrderHistoryTag();
        return $this;
    }
    public function setStatus_1($value) {
        $this->status = $value;
    }
    public function doStartTag_0() {
        try {
            $this->setName_1('Range Order History View');
            $this->setObjectFile_1('views.admin.orderhistory.UserNameOrderHistoryView');
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67509) {
            $jcN67509 = \JR::caught($jxN67509);
            if (($jcN67509 instanceof \java\lang\Exception)) {
                $e = $jcN67509;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67509;
            }
        }
    }
}

\tags\admin\UserNameOrderHistoryTag::jclinit();

