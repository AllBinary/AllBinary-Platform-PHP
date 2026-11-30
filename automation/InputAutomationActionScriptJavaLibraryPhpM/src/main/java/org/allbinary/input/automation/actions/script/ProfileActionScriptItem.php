<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script;

class ProfileActionScriptItem extends \javax\swing\tree\DefaultMutableTreeNode implements \org\allbinary\input\automation\actions\script\ProfileActionScriptItemInterface, \java\awt\event\ActionListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $jPopupMenu = null;
    public static $jci_ProfileActionScriptItem = false;
    public static $EDIT = 'Edit';
    public static $DELETE = 'Delete';
    public static $NEW_CONDITION = 'New Condition';
    public static $NEW_INPUT = 'New Input';
    public static $NEW_OUTPUT = 'New Output';
    public static $NEW_COLOR_AT = 'Color At';
    public static $NEW_TIME_INTERVAL = 'Time Interval';
    public static $NEW_ALWAYS = 'Always On/Off';
    public static $NEW_KEY_INPUT = 'Key';
    public static $NEW_MOUSE_INPUT = 'Mouse';
    public static $NEW_JOYSTICK_INPUT = 'Joystick';
    public static $NEW_IMAGE_OUTPUT = 'Image';

    public static function jclinit() {
        if (self::$jci_ProfileActionScriptItem) {
            return;
        }
        self::$jci_ProfileActionScriptItem = true;
    }

    public function initFields_ProfileActionScriptItem() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_ProfileActionScriptItem_2($label, $node) {
        $this->jinit_DefaultMutableTreeNode_1($label);
        $this->initFields_ProfileActionScriptItem();
        $this->init_0();
        $this->logUtil->putF_3(('Label: ' . \JR::s($label)), $this, $this->commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function jinit_ProfileActionScriptItem_1($label) {
        $this->jinit_DefaultMutableTreeNode_1($label);
        $this->initFields_ProfileActionScriptItem();
        $this->init_0();
        $this->logUtil->putF_3(('Label: ' . \JR::s($label)), $this, $this->commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function init_0() {
        $this->setJPopupMenu_1((new \org\allbinary\input\automation\actions\script\JPopupMenu())->jinit_JPopupMenu_0());
        $jMenuItemEdit = (new \org\allbinary\input\automation\actions\script\JMenuItem())->jinit_JMenuItem_1(self::$EDIT);
        $jMenuItemDelete = (new \org\allbinary\input\automation\actions\script\JMenuItem())->jinit_JMenuItem_1(self::$DELETE);
        $jMenuItemEdit->addActionListener_1($this);
        $jMenuItemDelete->addActionListener_1($this);
        $this->getJPopupMenu_0()->add_1($jMenuItemEdit);
        $this->getJPopupMenu_0()->add_1($jMenuItemDelete);
    }
    public function process_1($frame) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getJPopupMenu_0() {
        return $this->jPopupMenu;
    }
    public function showDialog_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function actionPerformed_1($actionEvent) {
        if ((\JV::compareTo_1($actionEvent->getActionCommand_0(), self::$EDIT) == 0)) {
            $this->showDialog_0();
        }
    }
    public function setJPopupMenu_1($jPopupMenu) {
        $this->jPopupMenu = $jPopupMenu;
    }
}

\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::jclinit();

