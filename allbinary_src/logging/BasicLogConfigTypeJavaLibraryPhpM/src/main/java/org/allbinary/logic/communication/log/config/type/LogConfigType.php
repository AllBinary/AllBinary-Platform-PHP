<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config\type;

class LogConfigType extends \java\lang\Object_ {
    public $name = null;
    public $description = null;
    public static $jci_LogConfigType = false;

    public static function jclinit() {
        if (self::$jci_LogConfigType) {
            return;
        }
        self::$jci_LogConfigType = true;
    }

    public function initFields_LogConfigType() {
        return $this;
    }
    public function jinit_LogConfigType_2($name, $description) {
        $this->jinit_Object_0();
        $this->initFields_LogConfigType();
        $this->name = $name;
        $this->description = $description;
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getDescription_0() {
        return $this->description;
    }
    public function setName_1($value) {
        $this->name = $value;
    }
    public function setDescription_1($value) {
        $this->description = $value;
    }
}

\org\allbinary\logic\communication\log\config\type\LogConfigType::jclinit();

