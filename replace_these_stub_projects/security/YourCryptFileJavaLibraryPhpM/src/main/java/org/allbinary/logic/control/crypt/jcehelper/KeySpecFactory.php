<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\crypt\jcehelper;

class KeySpecFactory extends \java\lang\Object_ {
    public static $jci_KeySpecFactory = false;
    public static $DES = 'DES';
    public static $DESEDE = 'DESede';

    public static function jclinit() {
        if (self::$jci_KeySpecFactory) {
            return;
        }
        self::$jci_KeySpecFactory = true;
    }

    public function initFields_KeySpecFactory() {
        return $this;
    }
    public function jinit_KeySpecFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_KeySpecFactory();
        return $this;
    }
    public static function getInstance_2($algorithm, $keyData) {
        return null;
    }
}

\org\allbinary\logic\control\crypt\jcehelper\KeySpecFactory::jclinit();

