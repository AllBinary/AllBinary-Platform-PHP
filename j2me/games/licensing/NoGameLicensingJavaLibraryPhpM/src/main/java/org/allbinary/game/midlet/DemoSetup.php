<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class DemoSetup extends \java\lang\Object_ {
    public static $jci_DemoSetup = false;

    public static function jclinit() {
        if (self::$jci_DemoSetup) {
            return;
        }
        self::$jci_DemoSetup = true;
    }

    public function initFields_DemoSetup() {
        return $this;
    }

    public function jinit_DemoSetup_0() {
        $this->jinit_Object_0();
        $this->initFields_DemoSetup();
        return $this;
    }
    public function init_1($gameMidlet) {
    }
}

\org\allbinary\game\midlet\DemoSetup::jclinit();

