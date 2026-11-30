<?php
// Generated Code Do Not Modify
namespace org\allbinary\audio;

class AudioContentTypeData extends \java\lang\Object_ {
    public $name = null;
    public static $jci_AudioContentTypeData = false;

    public static function jclinit() {
        if (self::$jci_AudioContentTypeData) {
            return;
        }
        self::$jci_AudioContentTypeData = true;
    }

    public function initFields_AudioContentTypeData() {
        return $this;
    }
    public function jinit_AudioContentTypeData_1($name) {
        $this->jinit_Object_0();
        $this->initFields_AudioContentTypeData();
        $this->name = $name;
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\audio\AudioContentTypeData::jclinit();

