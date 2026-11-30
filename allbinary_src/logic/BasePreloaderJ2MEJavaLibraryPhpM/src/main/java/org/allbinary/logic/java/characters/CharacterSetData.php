<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\characters;

class CharacterSetData extends \java\lang\Object_ {
    public $US_ASCII = null;
    public $ISO_8859_1 = null;
    public $UTF_8 = null;
    public $UTF_16 = null;
    public $UTF_16BE = null;
    public $UTF_16LE = null;
    public static $jci_CharacterSetData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CharacterSetData) {
            return;
        }
        self::$jci_CharacterSetData = true;
        self::$instance = (new \org\allbinary\logic\java\characters\CharacterSetData())->jinit_CharacterSetData_0();
    }

    public function initFields_CharacterSetData() {
        $this->US_ASCII = 'US-ASCII';
        $this->ISO_8859_1 = 'ISO-8859-1';
        $this->UTF_8 = 'UTF-8';
        $this->UTF_16 = 'UTF-16';
        $this->UTF_16BE = 'UTF-16BE';
        $this->UTF_16LE = 'UTF-16LE';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_CharacterSetData_0() {
        $this->jinit_Object_0();
        $this->initFields_CharacterSetData();
        return $this;
    }
}

\org\allbinary\logic\java\characters\CharacterSetData::jclinit();

