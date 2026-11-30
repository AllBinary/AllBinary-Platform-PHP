<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonResourceOpenGLESAnimationInterfaceFactoryInterfaceFactory extends \org\allbinary\input\motion\button\TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory {
    public static $jci_TouchButtonResourceOpenGLESAnimationInterfaceFactoryInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonResourceOpenGLESAnimationInterfaceFactoryInterfaceFactory) {
            return;
        }
        self::$jci_TouchButtonResourceOpenGLESAnimationInterfaceFactoryInterfaceFactory = true;
    }

    public function initFields_TouchButtonResourceOpenGLESAnimationInterfaceFactoryInterfaceFactory() {
        return $this;
    }
    public function jinit_TouchButtonResourceOpenGLESAnimationInterfaceFactoryInterfaceFactory_0() {
        $this->jinit_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory_1('OpenGL TouchButton Animations');
        $this->initFields_TouchButtonResourceOpenGLESAnimationInterfaceFactoryInterfaceFactory();
        return $this;
    }
    public function init_1($level) {
        parent::initImageCache_2(\org\allbinary\image\opengles\OpenGLImageCacheFactory::getInstance_0(), $level);
    }
    public function isFeature_0() {
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL)) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\input\motion\button\TouchButtonResourceOpenGLESAnimationInterfaceFactoryInterfaceFactory::jclinit();

