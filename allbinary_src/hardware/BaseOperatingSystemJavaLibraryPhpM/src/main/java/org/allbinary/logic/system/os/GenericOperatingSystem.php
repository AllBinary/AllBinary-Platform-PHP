<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os;

class GenericOperatingSystem extends \java\lang\Object_ implements \org\allbinary\logic\system\os\OperatingSystemInterface {
    public $osName = null;
    public $osArch = null;
    public $osVersion = null;
    public $characterSet = null;
    public $scalable = false;
    public static $jci_GenericOperatingSystem = false;

    public static function jclinit() {
        if (self::$jci_GenericOperatingSystem) {
            return;
        }
        self::$jci_GenericOperatingSystem = true;
    }

    public function initFields_GenericOperatingSystem() {
        $this->characterSet = (new \org\allbinary\logic\java\character\CharacterSet())->jinit_CharacterSet_0();
        $this->scalable = false;
        return $this;
    }
    public function jinit_GenericOperatingSystem_0() {
        $this->jinit_Object_0();
        $this->initFields_GenericOperatingSystem();
        $systemProperties = \org\allbinary\logic\system\os\SystemProperties::getInstance_0();
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        $EMPTY_STRING = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        if ($stringValidationUtil->isEmpty_1($systemProperties->getName_0())) {
            $this->osName = $EMPTY_STRING;
        } else {
            $this->osName = $systemProperties->getName_0();
        }
        if ($stringValidationUtil->isEmpty_1($systemProperties->getArch_0())) {
            $this->osArch = $EMPTY_STRING;
        } else {
            $this->osArch = $systemProperties->getArch_0();
        }
        if ($stringValidationUtil->isEmpty_1($systemProperties->getVersion_0())) {
            $this->osVersion = $EMPTY_STRING;
        } else {
            $this->osVersion = $systemProperties->getVersion_0();
        }
        return $this;
    }
    public function getName_0() {
        return $this->osName;
    }
    public function getVersion_0() {
        return $this->osVersion;
    }
    public function getArch_0() {
        return $this->osArch;
    }
    public function getCharacterSet_0() {
        return $this->characterSet;
    }
    public function isOverScan_0() {
        return false;
    }
    public function getOverScanXPercent_0() {
        return 100;
    }
    public function getOverScanYPercent_0() {
        return 100;
    }
    public function isScalable_0() {
        return $this->scalable;
    }
    public function isAutoHide_0() {
        return false;
    }
    public function toString_0() {
        $NEW_LINE = \org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE;
        $osBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $osBuffer->append_1("Operating System Info: \n");
        $osBuffer->append_1($this->getName_0());
        $osBuffer->append_1($NEW_LINE);
        $osBuffer->append_1($this->getArch_0());
        $osBuffer->append_1($NEW_LINE);
        $osBuffer->append_1($this->getVersion_0());
        $osBuffer->append_1($NEW_LINE);
        $osBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->getCharacterSet_0()));
        $osBuffer->append_1($NEW_LINE);
        return $osBuffer->toString_0();
    }
}

\org\allbinary\logic\system\os\GenericOperatingSystem::jclinit();

