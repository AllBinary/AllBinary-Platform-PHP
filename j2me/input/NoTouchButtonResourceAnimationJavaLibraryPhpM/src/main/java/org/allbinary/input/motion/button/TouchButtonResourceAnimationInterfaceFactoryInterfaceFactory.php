<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory extends \org\allbinary\animation\resource\BaseResourceAnimationInterfaceFactoryInterfaceFactory {
    public static $jci_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory) {
            return;
        }
        self::$jci_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory = true;
    }

    public function initFields_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory() {
        return $this;
    }
    public static function createFactory_0() {
        return (new \org\allbinary\input\motion\button\TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory())->jinit_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory_1('TouchButton Animations');
    }
    public function jinit_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory_1($name) {
        $this->jinit_BaseResourceAnimationInterfaceFactoryInterfaceFactory_4($name, \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0(), \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0(), \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0());
        $this->initFields_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory();
        return $this;
    }
    public function init_1($level) {
        $this->initImageCache_2(\org\allbinary\image\ImageCacheFactory::getInstance_0(), $level);
    }
    public function initImageCache_2($imageCache, $level) {
        if ($this->isInitialized_0()) {
            return;
        }
        parent::init_1($level);
    }
    public function isLoadingLevel_1($level) {
        $resourceLoadingLevelFactory = \org\allbinary\game\resource\ResourceLoadingLevelFactory::getInstance_0();
        if (($level == $resourceLoadingLevelFactory->LOAD_TOUCH->getLevel_0())) {
            return true;
        } else {
            return parent::isLoadingLevel_1($level);
        }
    }
    public function isFeature_0() {
        if ((!\org\allbinary\game\configuration\feature\Features::getInstance_0()->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL))) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\input\motion\button\TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory::jclinit();

