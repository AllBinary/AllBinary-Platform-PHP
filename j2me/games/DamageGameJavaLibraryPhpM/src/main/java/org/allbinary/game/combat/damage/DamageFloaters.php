<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\damage;

class DamageFloaters extends \org\allbinary\graphics\paint\Paintable {
    public static $jci_DamageFloaters = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_DamageFloaters) {
            return;
        }
        self::$jci_DamageFloaters = true;
        self::$SINGLETON = (new \org\allbinary\game\combat\damage\DamageFloaters())->jinit_DamageFloaters_0();
    }

    public function initFields_DamageFloaters() {
        return $this;
    }

    public function jinit_DamageFloaters_0() {
        $this->jinit_Paintable_0();
        $this->initFields_DamageFloaters();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function add_1($damage) {
    }
}

\org\allbinary\game\combat\damage\DamageFloaters::jclinit();

