<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig\generator;

class TransformInfoObjectConfigGenerator extends \java\lang\Object_ implements \org\allbinary\logic\visual\transform\info\objectConfig\generator\TransformInfoObjectConfigGeneratorInterface {
    public $commonStrings = null;
    public static $jci_TransformInfoObjectConfigGenerator = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoObjectConfigGenerator) {
            return;
        }
        self::$jci_TransformInfoObjectConfigGenerator = true;
    }

    public function initFields_TransformInfoObjectConfigGenerator() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_TransformInfoObjectConfigGenerator_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectConfigGenerator();
        return $this;
    }
    public function process_1($input) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\generator\TransformInfoObjectConfigGenerator::jclinit();

