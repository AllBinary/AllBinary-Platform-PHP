<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system;

class SoftwareInformation extends \java\lang\Object_ {
    public $name = null;
    public $shortName = null;
    public $version = null;
    public static $jci_SoftwareInformation = false;

    public static function jclinit() {
        if (self::$jci_SoftwareInformation) {
            return;
        }
        self::$jci_SoftwareInformation = true;
    }

    public function initFields_SoftwareInformation() {
        return $this;
    }
    public function jinit_SoftwareInformation_3($name, $version, $shortName) {
        $this->jinit_Object_0();
        $this->initFields_SoftwareInformation();
        $this->name = $name;
        $this->version = $version;
        $this->shortName = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($shortName)->append_1(\org\allbinary\KotlinUtil::getShortName_0())->toString_0();
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getVersion_0() {
        return $this->version;
    }
    public function toShortString_0() {
        return $this->shortName;
    }
    public function toString_0() {
        $NAME = 'Name: ';
        $VERSION = 'Version: ';
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($NAME);
        $stringBuffer->append_1($this->getName_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1($VERSION);
        $stringBuffer->append_1($this->getVersion_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\system\SoftwareInformation::jclinit();

