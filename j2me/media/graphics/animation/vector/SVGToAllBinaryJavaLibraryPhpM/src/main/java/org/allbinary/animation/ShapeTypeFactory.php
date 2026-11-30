<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class ShapeTypeFactory extends \java\lang\Object_ {
    public $KEY_LINE = null;
    public $KEY_CIRCLE = null;
    public $KEY_RECTANGLE = null;
    public $KEY_RECT = null;
    public $LINE = null;
    public $CIRCLE = null;
    public $RECTANGLE = null;
    public static $jci_ShapeTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ShapeTypeFactory) {
            return;
        }
        self::$jci_ShapeTypeFactory = true;
        self::$instance = (new \org\allbinary\animation\ShapeTypeFactory())->jinit_ShapeTypeFactory_0();
    }

    public function initFields_ShapeTypeFactory() {
        $this->KEY_LINE = 'line';
        $this->KEY_CIRCLE = 'circle';
        $this->KEY_RECTANGLE = 'rectangle';
        $this->KEY_RECT = 'rect';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ShapeTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ShapeTypeFactory();
        $this->LINE = (new \org\allbinary\animation\ShapeType())->jinit_ShapeType_1($this->KEY_LINE);
        $this->CIRCLE = (new \org\allbinary\animation\ShapeType())->jinit_ShapeType_1($this->KEY_CIRCLE);
        $this->RECTANGLE = (new \org\allbinary\animation\ShapeType())->jinit_ShapeType_1($this->KEY_RECTANGLE);
        return $this;
    }
}

\org\allbinary\animation\ShapeTypeFactory::jclinit();

