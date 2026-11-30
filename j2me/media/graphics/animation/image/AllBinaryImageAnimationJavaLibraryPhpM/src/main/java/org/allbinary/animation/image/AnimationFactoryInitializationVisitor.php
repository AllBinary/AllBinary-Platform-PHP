<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AnimationFactoryInitializationVisitor extends \java\lang\Object_ {
    public $width = 0;
    public $height = 0;
    public $dx = 0;
    public $dy = 0;
    public $originalDx = 0;
    public $originalDy = 0;
    public static $jci_AnimationFactoryInitializationVisitor = false;

    public static function jclinit() {
        if (self::$jci_AnimationFactoryInitializationVisitor) {
            return;
        }
        self::$jci_AnimationFactoryInitializationVisitor = true;
    }

    public function initFields_AnimationFactoryInitializationVisitor() {
        return $this;
    }

    public function jinit_AnimationFactoryInitializationVisitor_0() {
        $this->jinit_Object_0();
        $this->initFields_AnimationFactoryInitializationVisitor();
        return $this;
    }
    public function visit_0() {
    }
    public function toString_0() {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\math\PositionStrings::getInstance_0()->DX_LABEL)->appendfloat_1(\JR::f32($this->dx));
        $stringBuffer->append_1(\org\allbinary\math\PositionStrings::getInstance_0()->DY_LABEL)->appendfloat_1(\JR::f32($this->dy));
        $stringBuffer->append_1($commonLabels->WIDTH_LABEL);
        $stringBuffer->appendint_1($this->width);
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($commonLabels->HEIGHT_LABEL);
        $stringBuffer->appendint_1($this->height);
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\animation\image\AnimationFactoryInitializationVisitor::jclinit();

