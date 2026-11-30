<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig\generator;

class BasicGenerator extends \org\allbinary\logic\visual\transform\info\objectConfig\generator\TransformInfoObjectConfigGenerator {
    public $logUtil = null;
    public static $jci_BasicGenerator = false;

    public static function jclinit() {
        if (self::$jci_BasicGenerator) {
            return;
        }
        self::$jci_BasicGenerator = true;
    }

    public function initFields_BasicGenerator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicGenerator_0() {
        $this->jinit_TransformInfoObjectConfigGenerator_0();
        $this->initFields_BasicGenerator();
        return $this;
    }
    public function process_1($input) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3('Processing', $this, $this->commonStrings->PROCESS);
        }
        return $input;
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\generator\BasicGenerator::jclinit();

