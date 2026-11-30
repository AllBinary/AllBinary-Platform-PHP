<?php
// Generated Code Do Not Modify
namespace org\allbinary\media;

class ScaleProperties extends \java\lang\Object_ {
    public $scaleX = 0.0;
    public $scaleY = 0.0;
    public $scaleWidth = 0;
    public $scaleHeight = 0;
    public $shouldScale = false;
    public static $jci_ScaleProperties = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ScaleProperties) {
            return;
        }
        self::$jci_ScaleProperties = true;
        self::$instance = (new \org\allbinary\media\ScaleProperties())->jinit_ScaleProperties_0();
    }

    public function initFields_ScaleProperties() {
        $this->scaleX = \JR::f32(1.0);
        $this->scaleY = \JR::f32(1.0);
        return $this;
    }

    public function jinit_ScaleProperties_0() {
        $this->jinit_Object_0();
        $this->initFields_ScaleProperties();
        return $this;
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->COLON_SEP)->appendboolean_1($this->shouldScale)->append_1('scaleX: ')->appendfloat_1($this->scaleX)->append_1('scaleY: ')->appendfloat_1($this->scaleY)->append_1('scaleWidth: ')->appendint_1($this->scaleWidth)->append_1('scaleHeight: ')->appendint_1($this->scaleHeight)->toString_0();
    }
}

\org\allbinary\media\ScaleProperties::jclinit();

