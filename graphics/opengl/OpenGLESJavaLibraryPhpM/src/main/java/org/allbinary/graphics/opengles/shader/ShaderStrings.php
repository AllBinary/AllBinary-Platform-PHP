<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class ShaderStrings extends \java\lang\Object_ {
    public $NO_PROGRAM_HANDLE = null;
    public $UNIFORM_BLOCK_HANDLE = null;
    public $UNIFORM_HANDLE = null;
    public $UNIFORM_ATTRIBUTE_HANDLE = null;
    public static $jci_ShaderStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ShaderStrings) {
            return;
        }
        self::$jci_ShaderStrings = true;
        self::$instance = (new \org\allbinary\graphics\opengles\shader\ShaderStrings())->jinit_ShaderStrings_0();
    }

    public function initFields_ShaderStrings() {
        $this->NO_PROGRAM_HANDLE = 'No program handle';
        $this->UNIFORM_BLOCK_HANDLE = 'Uniform Block Handle: ';
        $this->UNIFORM_HANDLE = 'Uniform Handle: ';
        $this->UNIFORM_ATTRIBUTE_HANDLE = 'Uniform Attribute Handle: ';
        return $this;
    }

    public function jinit_ShaderStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_ShaderStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\opengles\shader\ShaderStrings::jclinit();

