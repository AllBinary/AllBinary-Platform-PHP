<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class BaseImageAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $animationFactoryImageScaleUtil = null;
    public $image = null;
    public $animationBehaviorFactory = null;
    public $sequenceArray = null;
    public $animationFactoryInitializationVisitor = null;
    public $scaleProperties = null;
    public static $jci_BaseImageAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_BaseImageAnimationFactory) {
            return;
        }
        self::$jci_BaseImageAnimationFactory = true;
    }

    public function initFields_BaseImageAnimationFactory() {
        $this->animationFactoryImageScaleUtil = \org\allbinary\image\AnimationFactoryImageScaleUtil::getInstance_0();
        $this->scaleProperties = \org\allbinary\media\ScaleProperties::$instance;
        return $this;
    }
    public static function createFactoryBase_5($image, $sequenceArray, $width, $height, $animationBehaviorFactory) {
        return (new \org\allbinary\animation\image\BaseImageAnimationFactory())->jinit_BaseImageAnimationFactory_7($image, $sequenceArray, $width, $height, 0, 0, $animationBehaviorFactory);
    }
    public function jinit_BaseImageAnimationFactory_7($image, $sequenceArray, $width, $height, $dx, $dy, $animationBehaviorFactory) {
        $this->jinit_Object_0();
        $this->initFields_BaseImageAnimationFactory();
        $this->animationFactoryInitializationVisitor = (new \org\allbinary\animation\image\AnimationFactoryInitializationVisitor())->jinit_AnimationFactoryInitializationVisitor_0();
        $this->image = $image;
        $this->animationFactoryInitializationVisitor->width = $width;
        $this->animationFactoryInitializationVisitor->height = $height;
        $this->animationBehaviorFactory = $animationBehaviorFactory;
        $this->sequenceArray = $sequenceArray;
        $this->animationFactoryInitializationVisitor->dx = $dx;
        $this->animationFactoryInitializationVisitor->dy = $dy;
        return $this;
    }
    public function getInstance_1($instanceId) {
        return \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1($instanceId);
    }
    public function getImage_0() {
        return $this->image;
    }
    public function getSequenceArray_0() {
        return $this->sequenceArray;
    }
    public function setInitialScale_1($scaleProperties) {
        $this->scaleProperties = $scaleProperties;
        if ($this->scaleProperties->shouldScale) {
            $this->scaleProperties->scaleWidth = \JR::d2i((\JR::f32(\JR::f32($this->animationFactoryInitializationVisitor->width) * $this->scaleProperties->scaleX)));
            $this->scaleProperties->scaleHeight = \JR::d2i((\JR::f32(\JR::f32($this->animationFactoryInitializationVisitor->height) * $this->scaleProperties->scaleY)));
        } else {
        }
    }
    public function getAnimationFactoryInitializationVisitorP_0() {
        return $this->animationFactoryInitializationVisitor;
    }
    public function getScalePropertiesP_0() {
        return $this->scaleProperties;
    }
    public function toString_0() {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(parent::toString_0());
        $stringBuffer->append_1($commonLabels->HEIGHT_LABEL);
        $stringBuffer->appendint_1($this->image->getHeight_0());
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($this->animationFactoryInitializationVisitor->toString_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\animation\image\BaseImageAnimationFactory::jclinit();

