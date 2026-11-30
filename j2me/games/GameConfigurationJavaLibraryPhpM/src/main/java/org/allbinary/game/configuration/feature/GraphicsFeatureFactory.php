<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class GraphicsFeatureFactory extends \java\lang\Object_ {
    public $NONE = null;
    public $TRANSPARENT_IMAGE_CREATION = null;
    public $IMAGE_GRAPHICS = null;
    public $IMAGE_ROTATION_ON_THE_FLY = null;
    public $IMAGE_TO_ARRAY_GRAPHICS = null;
    public $SPRITE_QUARTER_ROTATION_GRAPHICS = null;
    public $SPRITE_FULL_GRAPHICS = null;
    public $VECTOR_GRAPHICS = null;
    public $VECTOR_TO_IMAGE_GRAPHICS = null;
    public static $jci_GraphicsFeatureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GraphicsFeatureFactory) {
            return;
        }
        self::$jci_GraphicsFeatureFactory = true;
        self::$instance = (new \org\allbinary\game\configuration\feature\GraphicsFeatureFactory())->jinit_GraphicsFeatureFactory_0();
    }

    public function initFields_GraphicsFeatureFactory() {
        $this->NONE = (new \org\allbinary\game\configuration\feature\GraphicsFeature())->jinit_GraphicsFeature_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING);
        $this->TRANSPARENT_IMAGE_CREATION = (new \org\allbinary\game\configuration\feature\GraphicsFeature())->jinit_GraphicsFeature_1('Transparent Image Creation');
        $this->IMAGE_GRAPHICS = (new \org\allbinary\game\configuration\feature\GraphicsFeature())->jinit_GraphicsFeature_1('Image Graphics');
        $this->IMAGE_ROTATION_ON_THE_FLY = (new \org\allbinary\game\configuration\feature\GraphicsFeature())->jinit_GraphicsFeature_1('Image Rotated On The Fly');
        $this->IMAGE_TO_ARRAY_GRAPHICS = (new \org\allbinary\game\configuration\feature\GraphicsFeature())->jinit_GraphicsFeature_1('Image To Array Graphics');
        $this->SPRITE_QUARTER_ROTATION_GRAPHICS = (new \org\allbinary\game\configuration\feature\GraphicsFeature())->jinit_GraphicsFeature_1('Sprite Quarter Rotation Graphics');
        $this->SPRITE_FULL_GRAPHICS = (new \org\allbinary\game\configuration\feature\GraphicsFeature())->jinit_GraphicsFeature_1('Sprite Full Rotation Graphics');
        $this->VECTOR_GRAPHICS = (new \org\allbinary\game\configuration\feature\GraphicsFeature())->jinit_GraphicsFeature_1('BasicArrayList Graphics');
        $this->VECTOR_TO_IMAGE_GRAPHICS = (new \org\allbinary\game\configuration\feature\GraphicsFeature())->jinit_GraphicsFeature_1('BasicArrayList To Image Graphics');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GraphicsFeatureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GraphicsFeatureFactory();
        return $this;
    }
}

\org\allbinary\game\configuration\feature\GraphicsFeatureFactory::jclinit();

