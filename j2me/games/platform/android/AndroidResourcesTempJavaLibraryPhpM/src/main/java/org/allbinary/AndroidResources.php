<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class AndroidResources extends \java\lang\Object_ {
    public $drawable = null;
    public $id = null;
    public $layout = null;
    public $raw = null;
    public $string = null;
    public static $jci_AndroidResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AndroidResources) {
            return;
        }
        self::$jci_AndroidResources = true;
        self::$instance = (new \org\allbinary\AndroidResources())->jinit_AndroidResources_0();
    }

    public function initFields_AndroidResources() {
        $this->drawable = (new \org\allbinary\game\testgamedemo\R_drawable())->jinit_R_drawable_0();
        $this->id = (new \org\allbinary\game\testgamedemo\R_id())->jinit_R_id_0();
        $this->layout = (new \org\allbinary\game\testgamedemo\R_layout())->jinit_R_layout_0();
        $this->raw = (new \org\allbinary\game\testgamedemo\R_raw())->jinit_R_raw_0();
        $this->string = (new \org\allbinary\game\testgamedemo\R_string())->jinit_R_string_0();
        return $this;
    }

    public function jinit_AndroidResources_0() {
        $this->jinit_Object_0();
        $this->initFields_AndroidResources();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\AndroidResources::jclinit();

