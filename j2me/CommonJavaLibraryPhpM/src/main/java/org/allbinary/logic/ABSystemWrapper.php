<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic;

class ABSystemWrapper extends \java\lang\Object_ {
    public static $jci_ABSystemWrapper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ABSystemWrapper) {
            return;
        }
        self::$jci_ABSystemWrapper = true;
        self::$instance = (new \org\allbinary\logic\ABSystemWrapper())->jinit_ABSystemWrapper_0();
    }

    public function initFields_ABSystemWrapper() {
        return $this;
    }

    public function jinit_ABSystemWrapper_0() {
        $this->jinit_Object_0();
        $this->initFields_ABSystemWrapper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function arraycopy_5($src, $srcPos, $dest, $destPos, $length) {
        \java\lang\System::arraycopy_5($src, $srcPos, $dest, $destPos, $length);
    }
    public function currentTimeMillis_0() {
        return \java\lang\System::currentTimeMillis_0();
    }
}

\org\allbinary\logic\ABSystemWrapper::jclinit();

