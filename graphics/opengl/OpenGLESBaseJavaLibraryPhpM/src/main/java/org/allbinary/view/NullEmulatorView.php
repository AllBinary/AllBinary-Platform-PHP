<?php
// Generated Code Do Not Modify
namespace org\allbinary\view;

class NullEmulatorView extends \java\lang\Object_ implements \org\allbinary\view\EmulatorViewInterface {
    public static $jci_NullEmulatorView = false;
    public static $NULL_EMULATOR_VIEW = null;

    public static function jclinit() {
        if (self::$jci_NullEmulatorView) {
            return;
        }
        self::$jci_NullEmulatorView = true;
        self::$NULL_EMULATOR_VIEW = (new \org\allbinary\view\NullEmulatorView())->jinit_NullEmulatorView_0();
    }

    public function initFields_NullEmulatorView() {
        return $this;
    }

    public function jinit_NullEmulatorView_0() {
        $this->jinit_Object_0();
        $this->initFields_NullEmulatorView();
        return $this;
    }
    public function setMidlet_1($midlet) {
    }
    public function onEmulatorInitComplete_1($midletActivity) {
    }
    public function onSetDisplayable_1($displayable) {
    }
}

\org\allbinary\view\NullEmulatorView::jclinit();

